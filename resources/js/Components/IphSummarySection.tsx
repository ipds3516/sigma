import { useMemo } from 'react';
import { router } from '@inertiajs/react';
import { Badge, Button, CardPlain, Divider } from '@idds/react';
import {
    IconArrowRight,
    IconMinus,
    IconTrendingDown,
    IconTrendingUp,
} from '@tabler/icons-react';
import type { ApexOptions } from 'apexcharts';
import ApexChart from '@/Components/ApexChart';
import EmptyStateCard from '@/Components/EmptyStateCard';
import type { IphComparisonItem, IphData, IphTrendData } from '@/types/sigma';
import { BULAN_NAMES, formatDecimal } from '@/utils/formatters';

interface IphSummarySectionProps {
    iphData: IphData;
    iphComparison: IphComparisonItem[];
    iphTrend: IphTrendData;
    showDetailLink?: boolean;
    trendChartHeight?: number;
}

/**
 * Bagian ringkasan Indeks Perkembangan Harga (IPH), grafik perbandingan wilayah,
 * dan grafik tren historis IPH. Digunakan ulang pada halaman Dashboard dan IPH.
 */
export default function IphSummarySection({
    iphData,
    iphComparison,
    iphTrend,
    showDetailLink = false,
    trendChartHeight = 320,
}: IphSummarySectionProps) {
    const comparisonChart = useMemo(() => {
        const categories = iphComparison.map((item) => item.region.nama);
        const data = iphComparison.map((item) =>
            item.has_data && item.iph ? Number(item.iph.perubahan_iph) : null
        );

        const colors = categories.map((regionName) => {
            if (regionName === 'Kabupaten Mojokerto') return '#ec7303';
            if (regionName === 'Kabupaten Sidoarjo') return '#f02d2d';
            if (regionName === 'Kabupaten Jombang') return '#288034';
            if (regionName === 'Kota Mojokerto') return '#0968f6';
            return '#8935cb';
        });

        const options: ApexOptions = {
            plotOptions: {
                bar: {
                    horizontal: true,
                    borderRadius: 4,
                    distributed: true,
                    dataLabels: { position: 'top' },
                },
            },
            colors,
            legend: { show: false },
            dataLabels: {
                enabled: true,
                offsetX: 30,
                style: {
                    colors: ['#374151'],
                    fontSize: '12px',
                    fontWeight: 600,
                },
                formatter: (val: number | string | number[]) => {
                    if (val === null || val === undefined) return 'Data belum tersedia';
                    return formatDecimal(Number(val), 2);
                },
            },
            xaxis: {
                categories,
                labels: {
                    formatter: (val: string) => formatDecimal(Number(val), 2),
                },
            },
            tooltip: {
                y: {
                    formatter: (val: number) =>
                        val === null || val === undefined
                            ? 'Data belum tersedia'
                            : formatDecimal(val, 2),
                },
            },
        };

        return {
            options,
            series: [{ name: 'IPH', data }],
        };
    }, [iphComparison]);

    const trendChartOptions: ApexOptions = useMemo(
        () => ({
            colors: ['#ec7303', '#f02d2d', '#288034', '#0968f6', '#8935cb', '#09bbf6', '#1bbfca'],
            dataLabels: {
                enabled: true,
                formatter: (val: number | string | number[]) =>
                    val !== null && val !== undefined ? formatDecimal(Number(val), 2) : '',
            },
            stroke: {
                width: 3,
                curve: 'smooth',
            },
            xaxis: {
                categories: iphTrend?.dates ?? [],
            },
            yaxis: {
                labels: {
                    formatter: (val: number) => formatDecimal(val, 2),
                },
            },
            tooltip: {
                y: {
                    formatter: (val: number) =>
                        val === null || val === undefined
                            ? 'Data belum tersedia'
                            : formatDecimal(val, 2),
                },
            },
            legend: {
                position: 'top',
                horizontalAlign: 'right',
            },
        }),
        [iphTrend]
    );

    if (!iphData?.has_data || !iphData.current) {
        return (
            <EmptyStateCard
                title="Data IPH belum tersedia"
                description="Belum ada data Indeks Perkembangan Harga (IPH) yang tercatat pada sistem."
            />
        );
    }

    const current = iphData.current;
    const change = iphData.change;
    const isUp = change !== null && change !== undefined && change > 0;
    const isDown = change !== null && change !== undefined && change < 0;

    return (
        <div className="space-y-6">
            {showDetailLink && (
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 className="text-xl sm:text-2xl font-bold text-content-primary">
                            Indeks Perkembangan Harga (IPH)
                        </h2>
                        <p className="text-sm text-content-secondary mt-0.5">
                            Pemantauan perkembangan IPH Kabupaten Mojokerto dan wilayah sekitar.
                        </p>
                    </div>
                    <Button
                        hierarchy="link"
                        size="md"
                        suffixIcon={<IconArrowRight size={16} />}
                        onClick={() => router.visit('/iph')}
                    >
                        Lihat Detail IPH
                    </Button>
                </div>
            )}

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {/* Primary IPH Card */}
                <CardPlain className="lg:col-span-1 bg-background-primary border-2 border-primary-500 rounded-xl p-6 flex flex-col justify-between">
                    <div>
                        <div className="flex items-start justify-between gap-2 mb-3">
                            <div>
                                <h4 className="text-lg font-bold text-content-primary">
                                    Kabupaten Mojokerto
                                </h4>
                                <p className="text-xs sm:text-sm text-content-secondary mt-0.5">
                                    Minggu ke-{current.minggu} {BULAN_NAMES[current.bulan]}{' '}
                                    {current.tahun}
                                </p>
                            </div>
                            <Badge variant="brand" type="fill" size="sm" rounded="full">
                                Wilayah Utama
                            </Badge>
                        </div>

                        <div className="my-4">
                            <span className="text-3xl sm:text-4xl font-extrabold text-content-primary tracking-tight">
                                {formatDecimal(Number(current.perubahan_iph), 4)}
                            </span>
                        </div>

                        <div className="flex flex-wrap items-center gap-2 text-sm">
                            {change !== null && change !== undefined ? (
                                <>
                                    <Badge
                                        variant={isUp ? 'error' : isDown ? 'success' : 'neutral'}
                                        type="soft"
                                        size="md"
                                        prefixIcon={
                                            isUp ? (
                                                <IconTrendingUp size={14} />
                                            ) : isDown ? (
                                                <IconTrendingDown size={14} />
                                            ) : (
                                                <IconMinus size={14} />
                                            )
                                        }
                                    >
                                        {isUp ? '+' : ''}
                                        {formatDecimal(change, 2)}
                                    </Badge>
                                    <span className="text-xs text-content-secondary">
                                        dari periode sebelumnya
                                    </span>
                                </>
                            ) : (
                                <span className="text-xs text-content-secondary">
                                    Belum ada data pembanding
                                </span>
                            )}
                        </div>
                    </div>

                    <div className="mt-5">
                        <Divider light className="mb-4" />
                        <h5 className="text-xs font-semibold uppercase tracking-wider text-content-secondary mb-2.5">
                            Ranking IPH
                        </h5>
                        <div className="grid grid-cols-3 gap-2 text-center">
                            <div className="rounded-lg bg-background-secondary p-2.5 border border-stroke-primary">
                                <span className="block text-[11px] text-content-secondary">
                                    Nasional
                                </span>
                                <span className="block text-sm font-bold text-content-primary mt-0.5">
                                    {current.ranking_nasional != null
                                        ? `#${current.ranking_nasional}`
                                        : 'Belum tersedia'}
                                </span>
                            </div>
                            <div className="rounded-lg bg-background-secondary p-2.5 border border-stroke-primary">
                                <span className="block text-[11px] text-content-secondary">
                                    Se-Jawa
                                </span>
                                <span className="block text-sm font-bold text-content-primary mt-0.5">
                                    {current.ranking_se_jawa != null
                                        ? `#${current.ranking_se_jawa}`
                                        : 'Belum tersedia'}
                                </span>
                            </div>
                            <div className="rounded-lg bg-background-secondary p-2.5 border border-stroke-primary">
                                <span className="block text-[11px] text-content-secondary">
                                    Jawa Timur
                                </span>
                                <span className="block text-sm font-bold text-content-primary mt-0.5">
                                    {current.ranking_jawa_timur != null
                                        ? `#${current.ranking_jawa_timur}`
                                        : 'Belum tersedia'}
                                </span>
                            </div>
                        </div>

                        {current.keterangan && (
                            <p className="text-xs text-content-secondary mt-4 pt-3 border-t border-stroke-primary">
                                {current.keterangan}
                            </p>
                        )}
                    </div>
                </CardPlain>

                {/* Comparison Chart */}
                <CardPlain className="lg:col-span-2 bg-background-primary border border-stroke-primary rounded-xl p-5 sm:p-6">
                    <h3 className="text-base font-bold text-content-primary mb-4">
                        Perbandingan Wilayah (IPH Terbaru)
                    </h3>
                    <ApexChart
                        type="bar"
                        height={240}
                        options={comparisonChart.options}
                        series={comparisonChart.series}
                    />
                </CardPlain>
            </div>

            {/* Trend Chart */}
            {iphTrend?.series && iphTrend.series.length > 0 && (
                <CardPlain className="bg-background-primary border border-stroke-primary rounded-xl p-5 sm:p-6">
                    <h3 className="text-base sm:text-lg font-bold text-content-primary mb-4">
                        Tren IPH
                    </h3>
                    <ApexChart
                        type="line"
                        height={trendChartHeight}
                        options={trendChartOptions}
                        series={iphTrend.series}
                    />
                </CardPlain>
            )}
        </div>
    );
}
