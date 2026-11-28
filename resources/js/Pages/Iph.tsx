import { useMemo, useState } from 'react';
import { Head, router } from '@inertiajs/react';
import {
    Badge,
    Button,
    CardPlain,
    Divider,
    MonthPicker,
    Table,
    YearPicker,
    type Column,
} from '@idds/react';
import { IconFilter } from '@tabler/icons-react';
import IphSummarySection from '@/Components/IphSummarySection';
import type {
    IphAnalyticalRow,
    IphComparisonItem,
    IphData,
    IphTrendData,
} from '@/types/sigma';
import { BULAN_NAMES, ROMAN_WEEKS, formatDecimal, formatRupiah } from '@/utils/formatters';

interface IphPageProps {
    iphData: IphData;
    iphComparison: IphComparisonItem[];
    iphTrend: IphTrendData;
    analyticalMatrix: IphAnalyticalRow[];
    startPeriode: string;
    endPeriode: string;
}

function parseYearMonth(ym: string): { year: number; month: number } {
    const [y, m] = ym.split('-').map(Number);
    return {
        year: Number.isFinite(y) ? y : new Date().getFullYear(),
        month: Number.isFinite(m) ? Math.max(0, Math.min(11, m - 1)) : 0,
    };
}

export default function Iph({
    iphData,
    iphComparison,
    iphTrend,
    analyticalMatrix,
    startPeriode,
    endPeriode,
}: IphPageProps) {
    const initialStart = parseYearMonth(startPeriode);
    const initialEnd = parseYearMonth(endPeriode);

    const [startMonth, setStartMonth] = useState<number>(initialStart.month);
    const [startYear, setStartYear] = useState<number>(initialStart.year);
    const [endMonth, setEndMonth] = useState<number>(initialEnd.month);
    const [endYear, setEndYear] = useState<number>(initialEnd.year);

    const handleFilter = () => {
        const sPeriode = `${startYear}-${String(startMonth + 1).padStart(2, '0')}`;
        const ePeriode = `${endYear}-${String(endMonth + 1).padStart(2, '0')}`;
        router.get(
            '/iph',
            { start_periode: sPeriode, end_periode: ePeriode },
            { preserveScroll: true }
        );
    };

    const primaryLatest = iphComparison.find((c) => c.is_primary)?.iph;
    const titlePeriode = primaryLatest
        ? `(Minggu Ke-${primaryLatest.minggu}, ${BULAN_NAMES[primaryLatest.bulan]} ${primaryLatest.tahun})`
        : '(Terbaru)';

    const analyticalColumns: Column[] = useMemo(
        () => [
            {
                header: 'Bulan & Tahun',
                accessor: 'periode',
                render: (row: IphAnalyticalRow) => (
                    <span className="font-medium text-content-primary whitespace-nowrap">
                        {BULAN_NAMES[row.bulan]} {row.tahun}
                    </span>
                ),
            },
            {
                header: 'Minggu',
                accessor: 'minggu',
                render: (row: IphAnalyticalRow) => (
                    <Badge variant="neutral" type="soft" size="sm">
                        {ROMAN_WEEKS[row.minggu] ?? row.minggu}
                    </Badge>
                ),
            },
            {
                header: 'IPH Kab. Mojokerto',
                accessor: 'reg_3516',
                render: (row: IphAnalyticalRow) =>
                    row.regions['3516'] !== undefined ? (
                        <span className="font-bold text-primary-600">
                            {formatDecimal(Number(row.regions['3516']), 4)}
                        </span>
                    ) : (
                        <span className="text-content-tertiary">-</span>
                    ),
            },
            {
                header: 'IPH Kab. Sidoarjo',
                accessor: 'reg_3515',
                render: (row: IphAnalyticalRow) =>
                    row.regions['3515'] !== undefined ? (
                        <span>{formatDecimal(Number(row.regions['3515']), 4)}</span>
                    ) : (
                        <span className="text-content-tertiary">-</span>
                    ),
            },
            {
                header: 'IPH Kab. Jombang',
                accessor: 'reg_3517',
                render: (row: IphAnalyticalRow) =>
                    row.regions['3517'] !== undefined ? (
                        <span>{formatDecimal(Number(row.regions['3517']), 4)}</span>
                    ) : (
                        <span className="text-content-tertiary">-</span>
                    ),
            },
            {
                header: 'IPH Kota Mojokerto',
                accessor: 'reg_3576',
                render: (row: IphAnalyticalRow) =>
                    row.regions['3576'] !== undefined ? (
                        <span>{formatDecimal(Number(row.regions['3576']), 4)}</span>
                    ) : (
                        <span className="text-content-tertiary">-</span>
                    ),
            },
            {
                header: 'Komoditas Penyumbang & Ranking (Kab. Mojokerto)',
                accessor: 'commodities',
                render: (row: IphAnalyticalRow) => (
                    <div className="min-w-[260px] space-y-2">
                        {row.commodities.length > 0 ? (
                            <ul className="list-disc list-inside text-xs sm:text-sm space-y-0.5 text-content-primary">
                                {row.commodities.map((com, i) => (
                                    <li key={com.id ?? i}>
                                        <span className="font-medium">{com.nama_komoditas}</span>{' '}
                                        <span className="text-content-secondary">
                                            (Andil: {formatDecimal(Number(com.andil), 4)})
                                        </span>
                                        {com.harga ? (
                                            <span className="text-content-primary font-semibold">
                                                {' '}
                                                | {formatRupiah(com.harga)}
                                            </span>
                                        ) : null}
                                    </li>
                                ))}
                            </ul>
                        ) : (
                            <span className="text-xs italic text-content-tertiary">
                                Tidak ada rincian komoditas
                            </span>
                        )}

                        {row.regions['3516'] !== undefined && (
                            <div className="flex flex-wrap gap-1.5 pt-1.5 border-t border-stroke-primary">
                                <Badge variant="neutral" type="soft" size="sm">
                                    Nasional:{' '}
                                    {row.ranking_nasional != null
                                        ? `#${row.ranking_nasional}`
                                        : '-'}
                                </Badge>
                                <Badge variant="neutral" type="soft" size="sm">
                                    Se-Jawa:{' '}
                                    {row.ranking_se_jawa != null ? `#${row.ranking_se_jawa}` : '-'}
                                </Badge>
                                <Badge variant="neutral" type="soft" size="sm">
                                    Jawa Timur:{' '}
                                    {row.ranking_jawa_timur != null
                                        ? `#${row.ranking_jawa_timur}`
                                        : '-'}
                                </Badge>
                            </div>
                        )}
                    </div>
                ),
            },
        ],
        []
    );

    return (
        <>
            <Head title="Indeks Perkembangan Harga (IPH)" />
            <div className="mb-6">
                <h1 className="text-xl sm:text-2xl font-bold text-content-primary">
                    Indeks Perkembangan Harga (IPH)
                </h1>
                <p className="text-sm text-content-secondary mt-1">
                    Evaluasi IPH mingguan dan komoditas penyumbang inflasi di Kabupaten Mojokerto
                    serta wilayah sekitar.
                </p>
            </div>

            <IphSummarySection
                iphData={iphData}
                iphComparison={iphComparison}
                iphTrend={iphTrend}
                trendChartHeight={360}
            />

            {/* Top Komoditas Penyumbang Inflasi */}
            {iphComparison.length > 0 && (
                <section className="mt-8">
                    <h2 className="text-lg font-bold text-content-primary mb-4">
                        Perbandingan Komoditas Penyumbang Inflasi {titlePeriode}
                    </h2>
                    <div className="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-6">
                        {iphComparison.map((comp) => (
                            <CardPlain
                                key={comp.region.kode_kab_kota}
                                className={`bg-background-primary rounded-xl p-5 border ${
                                    comp.is_primary
                                        ? 'border-2 border-primary-500'
                                        : 'border-stroke-primary'
                                }`}
                            >
                                <div className="flex items-start justify-between gap-2 mb-2">
                                    <h3 className="font-bold text-content-primary">
                                        {comp.region.nama}
                                    </h3>
                                    {comp.is_primary && (
                                        <Badge variant="brand" type="fill" size="sm">
                                            UTAMA
                                        </Badge>
                                    )}
                                </div>

                                <div className="flex items-center gap-2 text-sm mb-3">
                                    <span className="text-content-secondary">Nilai IPH:</span>
                                    {comp.has_data && comp.iph ? (
                                        <Badge
                                            variant={
                                                Number(comp.iph.perubahan_iph) > 0
                                                    ? 'error'
                                                    : 'success'
                                            }
                                            type="soft"
                                            size="md"
                                        >
                                            {formatDecimal(Number(comp.iph.perubahan_iph), 4)}
                                        </Badge>
                                    ) : (
                                        <span className="text-xs italic text-content-tertiary">
                                            Data Kosong
                                        </span>
                                    )}
                                </div>

                                <Divider light className="my-3" />

                                <p className="text-[11px] font-semibold uppercase tracking-wider text-content-tertiary mb-3">
                                    Top 3 Komoditas
                                </p>

                                {comp.has_data &&
                                comp.iph?.commodities &&
                                comp.iph.commodities.length > 0 ? (
                                    <div className="space-y-2.5">
                                        {comp.iph.commodities.map((commodity, index) => (
                                            <div
                                                key={commodity.id ?? index}
                                                className="flex items-start gap-2.5"
                                            >
                                                <Badge
                                                    variant="neutral"
                                                    type="soft"
                                                    size="sm"
                                                    rounded="full"
                                                >
                                                    {index + 1}
                                                </Badge>
                                                <div className="min-w-0">
                                                    <p className="text-sm font-semibold text-content-primary leading-tight">
                                                        {commodity.nama_komoditas}
                                                    </p>
                                                    <p className="text-xs text-content-secondary mt-0.5">
                                                        Andil:{' '}
                                                        <strong className="text-content-primary">
                                                            {formatDecimal(
                                                                Number(commodity.andil),
                                                                4
                                                            )}
                                                        </strong>
                                                        {commodity.harga ? (
                                                            <>
                                                                {' '}
                                                                &bull;{' '}
                                                                <strong className="text-content-primary">
                                                                    {formatRupiah(commodity.harga)}
                                                                </strong>
                                                            </>
                                                        ) : null}
                                                    </p>
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                ) : (
                                    <div className="py-4 px-3 rounded-lg bg-background-secondary border border-dashed border-stroke-primary text-center">
                                        <span className="text-xs italic text-content-secondary">
                                            Rincian komoditas tidak tersedia
                                        </span>
                                    </div>
                                )}
                            </CardPlain>
                        ))}
                    </div>
                </section>
            )}

            {/* Rincian Perkembangan IPH Mingguan */}
            <section className="mt-10">
                <h2 className="text-lg font-bold text-content-primary mb-4">
                    Rincian Perkembangan IPH Mingguan
                </h2>

                <CardPlain className="bg-background-primary border border-stroke-primary rounded-xl p-4 sm:p-5 mb-4 overflow-visible">
                    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                        <div className="lg:col-span-3">
                            <span className="block text-xs font-semibold text-content-secondary mb-1.5">
                                Bulan Awal
                            </span>
                            <MonthPicker
                                value={startMonth}
                                onChange={(m) => setStartMonth(m)}
                                locale="id"
                                size="md"
                                className="w-full"
                            />
                        </div>
                        <div className="lg:col-span-2">
                            <span className="block text-xs font-semibold text-content-secondary mb-1.5">
                                Tahun Awal
                            </span>
                            <YearPicker
                                value={startYear}
                                onChange={(y) => setStartYear(Number(y))}
                                minYear={2022}
                                maxYear={2030}
                                size="md"
                                className="w-full"
                            />
                        </div>
                        <div className="lg:col-span-3">
                            <span className="block text-xs font-semibold text-content-secondary mb-1.5">
                                Bulan Akhir
                            </span>
                            <MonthPicker
                                value={endMonth}
                                onChange={(m) => setEndMonth(m)}
                                locale="id"
                                size="md"
                                className="w-full"
                            />
                        </div>
                        <div className="lg:col-span-2">
                            <span className="block text-xs font-semibold text-content-secondary mb-1.5">
                                Tahun Akhir
                            </span>
                            <YearPicker
                                value={endYear}
                                onChange={(y) => setEndYear(Number(y))}
                                minYear={2022}
                                maxYear={2030}
                                size="md"
                                className="w-full"
                            />
                        </div>
                        <div className="sm:col-span-2 lg:col-span-2">
                            <Button
                                hierarchy="primary"
                                size="md"
                                prefixIcon={<IconFilter size={16} />}
                                onClick={handleFilter}
                                className="w-full justify-center"
                            >
                                Filter Periode
                            </Button>
                        </div>
                    </div>
                </CardPlain>

                <CardPlain className="bg-background-primary border border-stroke-primary rounded-xl p-4 sm:p-5 overflow-hidden">
                    <Table
                        columns={analyticalColumns}
                        data={analyticalMatrix}
                        rowKey="key"
                        showPagination={false}
                        showSearch={false}
                        striped
                        emptyState="Data IPH tidak ditemukan pada rentang periode ini."
                    />
                </CardPlain>
            </section>
        </>
    );
}
