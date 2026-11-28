import { useMemo } from 'react';
import { Head } from '@inertiajs/react';
import { Badge, CardPlain, Divider, Table, type Column } from '@idds/react';
import {
    IconAlertTriangle,
    IconMinus,
    IconTrendingDown,
    IconTrendingUp,
} from '@tabler/icons-react';
import type { ApexOptions } from 'apexcharts';
import ApexChart from '@/Components/ApexChart';
import DateFilterBar from '@/Components/DateFilterBar';
import type {
    BulogChartSeries,
    BulogComparisonRow,
    BulogSummaryItem,
    Region,
} from '@/types/sigma';
import { formatRupiah, formatShortDate } from '@/utils/formatters';

interface LaporanBulogProps {
    latestDate: string;
    selectedDate: string | null;
    dates: string[];
    summary: BulogSummaryItem[];
    chartData: Record<string, BulogChartSeries>;
    targetRegions: Region[];
    comparisonMatrix: BulogComparisonRow[];
}

export default function LaporanBulog({
    latestDate,
    selectedDate,
    dates,
    summary,
    chartData,
    targetRegions,
    comparisonMatrix,
}: LaporanBulogProps) {
    const categories = useMemo(() => dates.map(formatShortDate), [dates]);

    const hetMap = useMemo(() => {
        const map: Record<string, number> = {};
        summary.forEach((item) => {
            if (item.het > 0) {
                map[item.key] = item.het;
            }
        });
        return {
            sphp: map.sphp ?? 12500,
            medium: map.medium ?? 13500,
            premium: map.premium ?? 14900,
            minyakita: map.minyakita ?? 15700,
        };
    }, [summary]);

    const berasChart = useMemo(() => {
        const series = [chartData.premium, chartData.medium, chartData.sphp].filter(Boolean);
        const options: ApexOptions = {
            colors: ['#8935cb', '#eebb04', '#0956c3'],
            dataLabels: {
                enabled: true,
                formatter: (val: number | string | number[]) =>
                    val ? formatRupiah(Number(val)) : '',
            },
            stroke: {
                curve: 'smooth',
                width: 3,
            },
            annotations: {
                yaxis: [
                    {
                        y: hetMap.sphp,
                        borderColor: '#0956c3',
                        strokeDashArray: 5,
                        label: {
                            borderColor: '#0956c3',
                            style: { color: '#fff', background: '#0956c3', fontWeight: 600 },
                            text: `HET SPHP (${formatRupiah(hetMap.sphp)})`,
                        },
                    },
                    {
                        y: hetMap.medium,
                        borderColor: '#d97706',
                        strokeDashArray: 5,
                        label: {
                            borderColor: '#d97706',
                            style: { color: '#fff', background: '#d97706', fontWeight: 600 },
                            text: `HET Medium (${formatRupiah(hetMap.medium)})`,
                        },
                    },
                    {
                        y: hetMap.premium,
                        borderColor: '#f02d2d',
                        strokeDashArray: 5,
                        label: {
                            borderColor: '#f02d2d',
                            style: { color: '#fff', background: '#f02d2d', fontWeight: 600 },
                            text: `HET Premium (${formatRupiah(hetMap.premium)})`,
                        },
                    },
                ],
            },
            xaxis: { categories },
            yaxis: {
                labels: {
                    formatter: (val: number) => `Rp ${formatRupiah(val, false)}`,
                },
                min: (min: number) => (min && min < 10000 ? min : 10000),
                max: (max: number) => (max && max > 16000 ? max : 16000),
            },
            legend: {
                position: 'top',
                horizontalAlign: 'right',
            },
            tooltip: {
                y: {
                    formatter: (val: number) =>
                        val ? `Rp ${formatRupiah(val, false)}` : 'Data Kosong',
                },
            },
        };

        return { options, series };
    }, [chartData, categories, hetMap]);

    const minyakitaChart = useMemo(() => {
        const series = chartData.minyakita ? [chartData.minyakita] : [];
        const options: ApexOptions = {
            colors: ['#eebb04'],
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.4,
                    opacityTo: 0.05,
                    stops: [0, 90, 100],
                },
            },
            dataLabels: {
                enabled: true,
                formatter: (val: number | string | number[]) =>
                    val ? formatRupiah(Number(val)) : '',
            },
            stroke: { curve: 'smooth', width: 3 },
            annotations: {
                yaxis: [
                    {
                        y: hetMap.minyakita,
                        borderColor: '#f02d2d',
                        strokeDashArray: 5,
                        label: {
                            borderColor: '#f02d2d',
                            style: { color: '#fff', background: '#f02d2d', fontWeight: 600 },
                            text: `Batas HET Minyakita (${formatRupiah(hetMap.minyakita)})`,
                        },
                    },
                ],
            },
            xaxis: { categories },
            yaxis: {
                labels: {
                    formatter: (val: number) => `Rp ${formatRupiah(val, false)}`,
                },
                min: (min: number) => (min && min < 14000 ? min : 14000),
                max: (max: number) => (max && max > 17000 ? max : 17000),
            },
            legend: { show: false },
            tooltip: {
                y: {
                    formatter: (val: number) =>
                        val ? `Rp ${formatRupiah(val, false)}` : 'Data Kosong',
                },
            },
        };

        return { options, series };
    }, [chartData, categories, hetMap]);

    const comparisonColumns: Column[] = useMemo(() => {
        const baseCols: Column[] = [
            {
                header: 'Komoditas',
                accessor: 'nama',
                render: (row: BulogComparisonRow) => (
                    <span className="font-semibold text-content-primary block max-w-[130px] md:max-w-none whitespace-normal break-words md:whitespace-nowrap leading-snug">
                        {row.nama}
                    </span>
                ),
            },
            {
                header: 'Batas HET (Zona 1)',
                accessor: 'het',
                render: (row: BulogComparisonRow) => (
                    <span className="font-semibold text-content-secondary">
                        {row.het > 0 ? formatRupiah(row.het) : '-'}
                    </span>
                ),
            },
        ];

        const regionCols: Column[] = targetRegions.map((reg) => ({
            header: (
                <div className="flex flex-col items-start gap-1">
                    <span>
                        {reg.nama.replace('Kabupaten ', 'Kab. ').replace('Kota ', 'Kota ')}
                    </span>
                    {reg.kode_kab_kota === '3516' && (
                        <Badge variant="brand" type="soft" size="sm">
                            Utama
                        </Badge>
                    )}
                </div>
            ),
            accessor: `region_${reg.kode_kab_kota}`,
            render: (row: BulogComparisonRow) => {
                const regData = row.regions[reg.kode_kab_kota];
                if (!regData || regData.harga === null) {
                    return <span className="text-xs italic text-content-tertiary">Belum rilis</span>;
                }
                return (
                    <div className="flex items-center gap-1.5">
                        <span
                            className={`font-bold ${
                                regData.is_above_het
                                    ? 'text-content-negative'
                                    : 'text-content-primary'
                            }`}
                        >
                            {formatRupiah(regData.harga)}
                        </span>
                        {regData.is_above_het && (
                            <Badge variant="error" type="soft" size="sm">
                                &gt; HET
                            </Badge>
                        )}
                    </div>
                );
            },
        }));

        return [...baseCols, ...regionCols];
    }, [targetRegions]);

    return (
        <>
            <Head title="Laporan Khusus Bulog" />
            <DateFilterBar
                description="Pilih tanggal untuk melihat laporan Bulog di hari tersebut."
                actionUrl="/laporan-bulog"
                currentDate={selectedDate ?? latestDate}
                hasActiveFilter={Boolean(selectedDate)}
            />

            <div className="mb-6">
                <h1 className="text-xl sm:text-2xl font-bold text-content-primary">
                    Laporan Pemantauan Bulog Kab. Mojokerto
                </h1>
                <p className="text-sm text-content-secondary mt-1">
                    Pemantauan stabilitas harga Beras dan Minyakita terhadap Harga Eceran Tertinggi
                    (HET) selama 30 hari terakhir.
                </p>
            </div>

            {/* Harga Terkini vs HET */}
            <section className="mb-8">
                <h2 className="text-lg font-bold text-content-primary mb-4">
                    Harga Terkini vs HET
                </h2>
                <div className="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-6">
                    {summary.map((item) => (
                        <CardPlain
                            key={item.key}
                            className="bg-background-primary border border-stroke-primary rounded-xl p-5 flex flex-col justify-between"
                        >
                            <div>
                                <div className="flex items-start justify-between gap-2 mb-2">
                                    <h3 className="text-sm font-semibold text-content-secondary">
                                        {item.name}
                                    </h3>
                                    {item.is_above_het && (
                                        <Badge
                                            variant="error"
                                            type="fill"
                                            size="sm"
                                            prefixIcon={<IconAlertTriangle size={12} />}
                                        >
                                            DI ATAS HET
                                        </Badge>
                                    )}
                                </div>

                                <div className="my-2">
                                    <span
                                        className={`text-2xl font-bold ${
                                            item.is_above_het
                                                ? 'text-content-negative'
                                                : 'text-content-primary'
                                        }`}
                                    >
                                        {formatRupiah(item.current_price)}
                                    </span>
                                </div>
                            </div>

                            <div className="mt-3">
                                <Divider light className="mb-3" />
                                <div className="flex items-center justify-between gap-2 text-xs sm:text-sm">
                                    <div>
                                        <span className="block text-[11px] text-content-tertiary">
                                            Batas HET
                                        </span>
                                        <span className="font-semibold text-content-primary">
                                            {item.het > 0
                                                ? formatRupiah(item.het)
                                                : 'Belum Ditetapkan'}
                                        </span>
                                    </div>

                                    {item.delta !== 0 ? (
                                        <Badge
                                            variant={item.delta > 0 ? 'error' : 'success'}
                                            type="soft"
                                            size="sm"
                                            prefixIcon={
                                                item.delta > 0 ? (
                                                    <IconTrendingUp size={13} />
                                                ) : (
                                                    <IconTrendingDown size={13} />
                                                )
                                            }
                                        >
                                            {formatRupiah(Math.abs(item.delta))}
                                        </Badge>
                                    ) : (
                                        <Badge
                                            variant="neutral"
                                            type="soft"
                                            size="sm"
                                            prefixIcon={<IconMinus size={13} />}
                                        >
                                            Stabil
                                        </Badge>
                                    )}
                                </div>
                            </div>
                        </CardPlain>
                    ))}
                </div>
            </section>

            {/* Cross-Region Comparison Table (IDDS Table) */}
            <section className="mb-8">
                <h2 className="text-lg font-bold text-content-primary mb-4">
                    Komparasi Harga Komoditas Bulog Antar Wilayah Sekitar (Hari Ini)
                </h2>
                <CardPlain className="bg-background-primary border border-stroke-primary rounded-xl p-4 sm:p-5 overflow-hidden">
                    <Table
                        columns={comparisonColumns}
                        data={comparisonMatrix}
                        rowKey="key"
                        showPagination={false}
                        showSearch={false}
                        striped
                        emptyState="Data komparasi antar wilayah belum tersedia."
                    />
                </CardPlain>
            </section>

            {/* Chart Beras */}
            <section className="mb-8">
                <CardPlain className="bg-background-primary border border-stroke-primary rounded-xl p-5 sm:p-6">
                    <h2 className="text-lg font-bold text-content-primary">
                        Komparasi Tren Harga Beras (30 Hari)
                    </h2>
                    <p className="text-sm text-content-secondary mt-1 mb-4">
                        Melihat gap harga antara Beras Premium, Medium, dan SPHP.
                    </p>
                    <ApexChart
                        type="line"
                        height={380}
                        options={berasChart.options}
                        series={berasChart.series}
                    />
                </CardPlain>
            </section>

            {/* Chart Minyakita */}
            <section className="mb-4">
                <CardPlain className="bg-background-primary border border-stroke-primary rounded-xl p-5 sm:p-6">
                    <h2 className="text-lg font-bold text-content-primary">
                        Tren Harga Minyakita (30 Hari)
                    </h2>
                    <p className="text-sm text-content-secondary mt-1 mb-4">
                        Pemantauan kepatuhan harga pasar terhadap HET Minyakita.
                    </p>
                    <ApexChart
                        type="area"
                        height={340}
                        options={minyakitaChart.options}
                        series={minyakitaChart.series}
                    />
                </CardPlain>
            </section>
        </>
    );
}
