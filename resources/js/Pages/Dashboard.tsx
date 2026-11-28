import { useMemo } from 'react';
import { Head, router } from '@inertiajs/react';
import { Badge, Button, CardPlain, Divider } from '@idds/react';
import {
    IconAlertCircle,
    IconAlertTriangle,
    IconArrowRight,
    IconArrowsLeftRight,
    IconChevronRight,
    IconCircleCheck,
    IconMinus,
    IconTrendingDown,
    IconTrendingUp,
} from '@tabler/icons-react';
import type { ApexOptions } from 'apexcharts';
import ApexChart from '@/Components/ApexChart';
import CommodityVolatilityCard from '@/Components/CommodityVolatilityCard';
import DateFilterBar from '@/Components/DateFilterBar';
import EmptyStateCard from '@/Components/EmptyStateCard';
import IphSummarySection from '@/Components/IphSummarySection';
import type {
    EarlyWarningSummary,
    InsightItem,
    IphComparisonItem,
    IphData,
    IphTrendData,
    TrendData,
    VolatilityItem,
} from '@/types/sigma';
import { formatRupiah, formatShortDate } from '@/utils/formatters';

interface DashboardProps {
    top3: VolatilityItem[];
    trend: TrendData;
    summary: EarlyWarningSummary;
    iphData: IphData;
    iphComparison: IphComparisonItem[];
    iphTrend: IphTrendData;
    insights: InsightItem[];
    latestDateStr: string | null;
    selectedDate: string | null;
}

export default function Dashboard({
    top3,
    trend,
    summary,
    iphData,
    iphComparison,
    iphTrend,
    insights,
    latestDateStr,
    selectedDate,
}: DashboardProps) {
    const trendChart = useMemo(() => {
        if (!trend?.dates?.length || !trend?.trends?.length) {
            return null;
        }

        const categories = trend.dates.map(formatShortDate);
        const series = trend.trends.map((item) => {
            const dataMap: Record<string, number | null> = {};
            item.history.forEach((h) => {
                dataMap[h.date] = h.price;
            });
            return {
                name: item.variant_name,
                data: trend.dates!.map((d) => (dataMap[d] !== undefined ? dataMap[d] : null)),
            };
        });

        const options: ApexOptions = {
            colors: ['#f02d2d', '#eebb04', '#0956c3'],
            dataLabels: {
                enabled: true,
                formatter: (val: number | string | number[]) =>
                    val !== null && val !== undefined ? formatRupiah(Number(val)) : '',
            },
            stroke: {
                curve: 'smooth',
                width: 3,
            },
            xaxis: {
                categories,
            },
            yaxis: {
                labels: {
                    formatter: (val: number) => `Rp ${formatRupiah(val, false)}`,
                },
            },
            legend: {
                position: 'top',
                horizontalAlign: 'right',
            },
            tooltip: {
                y: {
                    formatter: (val: number) => `Rp ${formatRupiah(val, false)}`,
                },
            },
        };

        return { options, series };
    }, [trend]);

    const warningCards = [
        {
            label: 'Status Aman',
            threshold: 'Perubahan < 1,0%',
            count: summary.Aman ?? 0,
            href: '/perubahan-harga#aman',
            badgeVariant: 'success' as const,
            accentColor: '#3cc14e',
            iconBg: 'bg-positive-100 text-positive-600',
            icon: <IconCircleCheck size={24} />,
        },
        {
            label: 'Status Waspada',
            threshold: 'Perubahan 1,0% – 2,9%',
            count: summary.Waspada ?? 0,
            href: '/perubahan-harga#waspada',
            badgeVariant: 'warning' as const,
            accentColor: '#eebb04',
            iconBg: 'bg-warning-100 text-warning-600',
            icon: <IconAlertTriangle size={24} />,
        },
        {
            label: 'Status Siaga',
            threshold: 'Perubahan ≥ 3,0%',
            count: summary.Siaga ?? 0,
            href: '/perubahan-harga#siaga',
            badgeVariant: 'error' as const,
            accentColor: '#f02d2d',
            iconBg: 'bg-negative-100 text-negative-600',
            icon: <IconAlertCircle size={24} />,
        },
    ];

    const renderInsightIcon = (icon: string) => {
        if (icon === 'up') return <IconTrendingUp size={20} />;
        if (icon === 'down') return <IconTrendingDown size={20} />;
        if (icon === 'volatile') return <IconArrowsLeftRight size={20} />;
        return <IconMinus size={20} />;
    };

    const getInsightBadgeVariant = (severity: string) => {
        if (severity === 'danger') return 'error' as const;
        if (severity === 'success') return 'success' as const;
        if (severity === 'warning') return 'warning' as const;
        return 'info' as const;
    };

    return (
        <>
            <Head title="Dashboard" />
            {/* Date Filter */}
            <DateFilterBar
                description="Pilih tanggal untuk melihat kondisi gejolak harga di hari tersebut."
                actionUrl="/"
                currentDate={selectedDate ?? latestDateStr}
                hasActiveFilter={Boolean(selectedDate)}
            />

            {top3.length === 0 ? (
                <EmptyStateCard
                    title="Belum ada data tersedia"
                    description="Sistem belum memiliki data harga yang cukup untuk melakukan analisis gejolak."
                />
            ) : (
                <div className="space-y-8">
                    {/* Bulog Banner */}
                    <CardPlain
                        className="overflow-hidden rounded-xl border border-[#c15100]/40 p-0 cursor-pointer sigma-card-interactive"
                        onClick={() => router.visit('/laporan-bulog')}
                    >
                        <div className="bg-gradient-to-r from-[#ec7303] to-[#c15100] p-5 sm:p-6 text-white">
                            <div className="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <div className="space-y-2">
                                    <div>
                                        <Badge variant="warning" type="soft" size="sm" rounded="full">
                                            KHUSUS BULOG
                                        </Badge>
                                    </div>
                                    <h3 className="text-xl sm:text-2xl font-bold text-white">
                                        Laporan Stabilitas Harga Beras &amp; Minyakita
                                    </h3>
                                    <p className="text-sm text-white/90 max-w-2xl leading-relaxed">
                                        Pantau pergerakan harga 30 hari terakhir untuk Beras Premium,
                                        Medium, SPHP, dan Minyakita dengan indikator Harga Eceran
                                        Tertinggi (HET).
                                    </p>
                                </div>
                                <div className="shrink-0">
                                    <Button
                                        hierarchy="secondary"
                                        size="md"
                                        suffixIcon={<IconArrowRight size={16} />}
                                        onClick={(e) => {
                                            e.stopPropagation();
                                            router.visit('/laporan-bulog');
                                        }}
                                    >
                                        Lihat Laporan Khusus
                                    </Button>
                                </div>
                            </div>
                        </div>
                    </CardPlain>

                    {/* Early Warning Summary */}
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5 sigma-stagger">
                        {warningCards.map((card) => (
                            <CardPlain
                                key={card.label}
                                onClick={() => router.visit(card.href)}
                                className="overflow-hidden rounded-xl border border-stroke-primary bg-background-primary p-0 cursor-pointer sigma-card-interactive group"
                            >
                                <div
                                    className="p-5 flex items-center justify-between gap-4 border-l-4"
                                    style={{ borderLeftColor: card.accentColor }}
                                >
                                    <div className="min-w-0 space-y-2">
                                        <div className="flex items-center gap-2">
                                            <Badge
                                                variant={card.badgeVariant}
                                                type="soft"
                                                size="sm"
                                                rounded="full"
                                            >
                                                {card.label}
                                            </Badge>
                                        </div>
                                        <div className="flex items-baseline gap-2">
                                            <span className="text-3xl sm:text-4xl font-extrabold text-content-primary tracking-tight leading-none">
                                                {card.count}
                                            </span>
                                            <span className="text-sm font-medium text-content-secondary">
                                                Komoditas
                                            </span>
                                        </div>
                                        <p className="text-xs text-content-tertiary">
                                            {card.threshold}
                                        </p>
                                    </div>

                                    <div className="flex items-center gap-2 shrink-0">
                                        <div
                                            className={`h-12 w-12 rounded-xl flex items-center justify-center ${card.iconBg}`}
                                        >
                                            {card.icon}
                                        </div>
                                        <IconChevronRight
                                            size={18}
                                            className="text-content-tertiary group-hover:text-content-primary group-hover:translate-x-0.5 transition-all"
                                        />
                                    </div>
                                </div>
                            </CardPlain>
                        ))}
                    </div>

                    {/* Top 3 Volatile Commodities */}
                    <section>
                        <h3 className="text-lg font-bold text-content-primary mb-4">
                            Komoditas Paling Bergejolak Hari Ini
                        </h3>
                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 sigma-stagger">
                            {top3.map((item, idx) => (
                                <CommodityVolatilityCard
                                    key={item.variant_id ?? idx}
                                    item={item}
                                    rank={idx + 1}
                                />
                            ))}
                        </div>
                    </section>

                    {/* 7-Day Volatility Trend Chart */}
                    {trendChart && (
                        <section>
                            <CardPlain className="bg-background-primary border border-stroke-primary rounded-xl p-5 sm:p-6">
                                <h3 className="text-lg font-bold text-content-primary">
                                    3 Komoditas Paling Volatil — 7 Hari Terakhir
                                </h3>
                                <p className="text-sm text-content-secondary mt-1 mb-4">
                                    Pergerakan harga komoditas dengan volatilitas tertinggi
                                    berdasarkan perubahan harga harian.
                                </p>
                                <ApexChart
                                    type="line"
                                    height={340}
                                    options={trendChart.options}
                                    series={trendChart.series}
                                />
                            </CardPlain>
                        </section>
                    )}
                </div>
            )}

            {/* Insight Harga */}
            {insights.length > 0 && (
                <section className="mt-8">
                    <Divider light className="mb-8" />
                    <h3 className="text-lg font-bold text-content-primary mb-4">Insight Harga</h3>
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
                        {insights.map((insight, idx) => (
                            <CardPlain
                                key={`${insight.variant_name}-${idx}`}
                                className="bg-background-primary border border-stroke-primary rounded-xl p-5 flex flex-col gap-3"
                            >
                                <div className="flex items-center justify-between gap-2">
                                    <h4 className="text-base font-bold text-content-primary">
                                        {insight.variant_name}
                                    </h4>
                                    <Badge
                                        variant={getInsightBadgeVariant(insight.severity)}
                                        type="soft"
                                        size="md"
                                        rounded="full"
                                        prefixIcon={renderInsightIcon(insight.icon)}
                                    >
                                        {insight.icon === 'up'
                                            ? 'Naik'
                                            : insight.icon === 'down'
                                              ? 'Turun'
                                              : insight.icon === 'volatile'
                                                ? 'Fluktuatif'
                                                : 'Stabil'}
                                    </Badge>
                                </div>
                                <p className="text-sm text-content-secondary leading-relaxed">
                                    {insight.description}
                                </p>
                            </CardPlain>
                        ))}
                    </div>
                </section>
            )}

            {/* IPH Section */}
            <section className="mt-10">
                <Divider light className="mb-8" />
                <IphSummarySection
                    iphData={iphData}
                    iphComparison={iphComparison}
                    iphTrend={iphTrend}
                    showDetailLink
                />
            </section>
        </>
    );
}
