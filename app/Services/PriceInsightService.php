<?php

namespace App\Services;

use App\Models\DailyPrice;
use App\Models\Variant;
use Illuminate\Support\Facades\Config;

class PriceInsightService
{
    public function generateInsights(?string $endDate = null): array
    {
        // Settings
        $stableThreshold = Config::get('sigma.insights.stable_daily_change_percent', 1.0);
        $minTrendDays = Config::get('sigma.insights.minimum_consecutive_trend_days', 3);
        $minObs = Config::get('sigma.insights.minimum_observations', 3);
        $minVolatileChanges = Config::get('sigma.insights.minimum_volatile_direction_changes', 2);

        // Get latest 7 distinct available dates globally from daily_prices where harga is not null
        $dates = DailyPrice::whereNotNull('harga')
            ->select('tanggal')
            ->distinct()
            ->when($endDate, function($query) use ($endDate) {
                return $query->where('tanggal', '<=', $endDate);
            })
            ->orderBy('tanggal', 'desc')
            ->limit(7)
            ->pluck('tanggal')
            ->toArray();

        if (count($dates) < $minObs) {
            return []; // Not enough global data
        }

        // Sort ascending chronologically
        sort($dates);
        
        $primaryRegionId = \App\Models\Region::where('kode_kab_kota', '3516')->first()->id ?? 2;
        $variants = Variant::where('is_active', true)->where('is_public', true)->get();
        $candidates = [];

        foreach ($variants as $variant) {
            $prices = DailyPrice::where('variant_id', $variant->id)
                ->where('region_id', $primaryRegionId)
                ->whereIn('tanggal', $dates)
                ->whereNotNull('harga')
                ->orderBy('tanggal', 'asc')
                ->get();

            if ($prices->count() < $minObs) {
                continue;
            }

            $obs = $prices->pluck('harga')->toArray();
            $count = count($obs);

            $changes = [];
            $pctChanges = [];
            $directionChanges = 0;
            $currentDirection = 0; // 1 up, -1 down, 0 flat
            $consecutiveUp = 0;
            $consecutiveDown = 0;
            $maxConsecutiveUp = 0;
            $maxConsecutiveDown = 0;
            $maxDailyPct = 0;
            $isStableDaily = true;

            for ($i = 1; $i < $count; $i++) {
                $prev = $obs[$i - 1];
                $curr = $obs[$i];
                $diff = $curr - $prev;
                
                $pct = $prev > 0 ? ($diff / $prev) * 100 : 0;
                $absPct = abs($pct);
                
                $changes[] = $diff;
                $pctChanges[] = $pct;

                if ($absPct > $maxDailyPct) {
                    $maxDailyPct = $absPct;
                }

                if ($absPct > $stableThreshold) {
                    $isStableDaily = false;
                }

                $dir = 0;
                if ($curr > $prev) {
                    $dir = 1;
                    $consecutiveUp++;
                    $consecutiveDown = 0;
                } elseif ($curr < $prev) {
                    $dir = -1;
                    $consecutiveDown++;
                    $consecutiveUp = 0;
                } else {
                    $consecutiveUp = 0;
                    $consecutiveDown = 0;
                }

                if ($consecutiveUp > $maxConsecutiveUp) {
                    $maxConsecutiveUp = $consecutiveUp;
                }
                if ($consecutiveDown > $maxConsecutiveDown) {
                    $maxConsecutiveDown = $consecutiveDown;
                }

                if ($dir !== 0) {
                    if ($currentDirection !== 0 && $dir !== $currentDirection) {
                        $directionChanges++;
                    }
                    $currentDirection = $dir;
                }
            }

            $type = null;
            $score = 0;
            $title = '';
            $description = '';
            $icon = '';
            $severity = 'info';

            // Priorities: Upward Trend -> Downward Trend -> Spike -> Drop -> Volatile -> Stable
            
            $jumpThreshold = Config::get('sigma.insights.significant_jump_percent', 5.0);

            // 1. Upward Trend
            if ($maxConsecutiveUp >= $minTrendDays) {
                $streakStartIdx = -1;
                $currentStreak = 0;
                for ($i = 0; $i < count($changes); $i++) {
                    if ($changes[$i] > 0) {
                        if ($streakStartIdx === -1) $streakStartIdx = $i;
                        $currentStreak++;
                    } else {
                        if ($currentStreak >= $minTrendDays) break;
                        $streakStartIdx = -1;
                        $currentStreak = 0;
                    }
                }
                
                if ($currentStreak >= $minTrendDays) {
                    $startPrice = $obs[$streakStartIdx];
                    $endPrice = $obs[$streakStartIdx + $currentStreak];
                    $cumPct = $startPrice > 0 ? (($endPrice - $startPrice) / $startPrice) * 100 : 0;
                    
                    $type = 'upward';
                    $score = 1000 + $cumPct;
                    $title = 'Tren Naik';
                    
                    $formattedPct = number_format($cumPct, 2, ',', '.');
                    $description = "Mengalami kenaikan harga selama {$currentStreak} hari berturut-turut dengan kenaikan kumulatif +{$formattedPct}% dalam periode pengamatan.";
                    $icon = 'up';
                    $severity = 'danger'; // Upward price is usually negative for consumers
                }
            }
            
            // 2. Downward Trend
            if (!$type && $maxConsecutiveDown >= $minTrendDays) {
                $streakStartIdx = -1;
                $currentStreak = 0;
                for ($i = 0; $i < count($changes); $i++) {
                    if ($changes[$i] < 0) {
                        if ($streakStartIdx === -1) $streakStartIdx = $i;
                        $currentStreak++;
                    } else {
                        if ($currentStreak >= $minTrendDays) break;
                        $streakStartIdx = -1;
                        $currentStreak = 0;
                    }
                }
                
                if ($currentStreak >= $minTrendDays) {
                    $startPrice = $obs[$streakStartIdx];
                    $endPrice = $obs[$streakStartIdx + $currentStreak];
                    $cumPct = $startPrice > 0 ? (($endPrice - $startPrice) / $startPrice) * 100 : 0;
                    
                    $type = 'downward';
                    $score = 900 + abs($cumPct);
                    $title = 'Tren Turun';
                    
                    $formattedPct = number_format($cumPct, 2, ',', '.');
                    $description = "Mengalami penurunan harga selama {$currentStreak} hari berturut-turut dengan penurunan kumulatif {$formattedPct}% dalam periode pengamatan.";
                    $icon = 'down';
                    $severity = 'success';
                }
            }

            // 3. Sudden Spike (Lonjakan Signifikan)
            if (!$type) {
                // Find the single biggest positive jump
                $maxSpikePct = 0;
                foreach ($pctChanges ?? [] as $pct) {
                    if ($pct > $maxSpikePct) {
                        $maxSpikePct = $pct;
                    }
                }
                if ($maxSpikePct >= $jumpThreshold) {
                    $type = 'spike';
                    $score = 850 + $maxSpikePct; // slightly below trends, but above volatile
                    $title = 'Lonjakan Signifikan';
                    $formattedPct = number_format($maxSpikePct, 2, ',', '.');
                    $description = "Mengalami lonjakan harga yang signifikan (maksimal +{$formattedPct}% dalam sehari) pada kurun waktu 7 hari terakhir.";
                    $icon = 'up';
                    $severity = 'danger';
                }
            }
            
            // 4. Sudden Drop (Penurunan Signifikan)
            if (!$type) {
                // Find the single biggest negative drop
                $maxDropPct = 0;
                foreach ($pctChanges ?? [] as $pct) {
                    if ($pct < $maxDropPct) {
                        $maxDropPct = $pct;
                    }
                }
                if (abs($maxDropPct) >= $jumpThreshold) {
                    $type = 'drop';
                    $score = 840 + abs($maxDropPct);
                    $title = 'Penurunan Signifikan';
                    $formattedPct = number_format(abs($maxDropPct), 2, ',', '.');
                    $description = "Mengalami penurunan harga yang signifikan (maksimal -{$formattedPct}% dalam sehari) pada kurun waktu 7 hari terakhir.";
                    $icon = 'down';
                    $severity = 'success';
                }
            }

            // 5. Volatile
            if (!$type && $directionChanges >= $minVolatileChanges) {
                $type = 'volatile';
                $score = 800 + $directionChanges + $maxDailyPct;
                $title = 'Fluktuatif';
                $description = "Menunjukkan pergerakan harga yang fluktuatif dalam 7 hari terakhir dengan {$directionChanges} kali perubahan arah.";
                $icon = 'volatile';
                $severity = 'warning';
            }

            // 6. Stable
            if (!$type && $isStableDaily && $maxDailyPct <= $stableThreshold) {
                $type = 'stable';
                $stableFactor = $maxDailyPct == 0 ? 10 : max(0, 10 - ($maxDailyPct * 10));
                $score = 700 + $stableFactor; 
                $title = 'Relatif Stabil';
                $description = "Harga relatif stabil dalam 7 hari terakhir dengan perubahan harga harian yang rendah.";
                $icon = 'stable';
                $severity = 'info';
            }

            if ($type) {
                $candidates[] = [
                    'variant_id' => $variant->id,
                    'variant_name' => $variant->nama,
                    'variant_icon_path' => $variant->icon_path,
                    'type' => $type,
                    'title' => $title,
                    'description' => $description,
                    'icon' => $icon,
                    'severity' => $severity,
                    'score' => $score,
                ];
            }
        }

        if (empty($candidates)) {
            return [];
        }
        
        // We want a diversity of insight types, but we shouldn't discard a massive spike just to show a "stable" insight.
        // We will apply a score penalty to candidates whose type has already been selected, 
        // effectively "preferring" diversity without strictly enforcing it if a duplicate is very strong.
        $typePenalty = 100; // 100 point penalty for same type

        $selected = [];
        $selectedIds = [];
        $typesUsed = [];

        while (count($selected) < 3 && count($candidates) > 0) {
            // Find the candidate with the highest effective score
            $bestIdx = -1;
            $bestScore = -9999;

            foreach ($candidates as $idx => $c) {
                if (in_array($c['variant_id'], $selectedIds)) {
                    continue;
                }

                $effectiveScore = $c['score'];
                if (in_array($c['type'], $typesUsed)) {
                    // Apply penalty if this type is already represented
                    $typeCount = array_count_values($typesUsed)[$c['type']] ?? 0;
                    $effectiveScore -= ($typePenalty * $typeCount);
                }

                if ($effectiveScore > $bestScore) {
                    $bestScore = $effectiveScore;
                    $bestIdx = $idx;
                }
            }

            if ($bestIdx !== -1) {
                $best = $candidates[$bestIdx];
                $selected[] = $best;
                $selectedIds[] = $best['variant_id'];
                $typesUsed[] = $best['type'];
                // Remove from candidates to avoid re-evaluating unnecessarily, though the ID check handles it
                unset($candidates[$bestIdx]);
            } else {
                break;
            }
        }

        usort($selected, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        return $selected;
    }
}
