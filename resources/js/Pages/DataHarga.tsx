import { useMemo, useState } from 'react';
import { Head, router, usePage } from '@inertiajs/react';
import {
    Alert,
    Badge,
    Button,
    CardPlain,
    DatePicker,
    Pagination,
    SelectDropdown,
    type SelectOption,
} from '@idds/react';
import { IconDownload, IconRefresh, IconSearch } from '@tabler/icons-react';
import type { PageProps, PriceMatrixCell, VariantItem } from '@/types/sigma';
import {
    formatDecimal,
    formatFullDate,
    formatRupiah,
    iddsDateToIso,
    isoToIddsDate,
} from '@/utils/formatters';

interface PaginatedVariants {
    data: VariantItem[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number;
}

interface DataHargaProps {
    variantsPaginated: PaginatedVariants;
    allVariantsList: VariantItem[];
    matrix: Record<number, Record<string, PriceMatrixCell>>;
    latestDates: string[];
    startDate: string;
    endDate: string;
    variantIds: number[];
}

export default function DataHarga({
    variantsPaginated,
    allVariantsList,
    matrix,
    latestDates,
    startDate,
    endDate,
    variantIds,
}: DataHargaProps) {
    const { errors } = usePage<PageProps>().props;
    const errorMessages = Object.values(errors ?? {});

    const [startVal, setStartVal] = useState<string>(isoToIddsDate(startDate));
    const [endVal, setEndVal] = useState<string>(isoToIddsDate(endDate));
    const [selectedVariants, setSelectedVariants] = useState<number[]>(variantIds ?? []);

    const variantOptions: SelectOption[] = useMemo(
        () =>
            allVariantsList.map((v) => ({
                label: v.nama,
                value: v.id,
            })),
        [allVariantsList]
    );

    const buildQueryParams = (overrides?: { page?: number; per_page?: number }) => {
        const params: Record<string, any> = {};
        const sIso = iddsDateToIso(startVal);
        const eIso = iddsDateToIso(endVal);
        if (sIso) params.start_date = sIso;
        if (eIso) params.end_date = eIso;
        if (selectedVariants.length > 0) params.variant_id = selectedVariants;
        if (overrides?.page) params.page = overrides.page;
        if (overrides?.per_page) params.per_page = overrides.per_page;
        return params;
    };

    const handleFilter = () => {
        router.get('/data-harga', buildQueryParams({ page: 1, per_page: variantsPaginated.per_page }), {
            preserveScroll: true,
        });
    };

    const handleReset = () => {
        setSelectedVariants([]);
        router.get('/data-harga', {}, { preserveScroll: true });
    };

    const handlePageChange = (newPage: number) => {
        router.get(
            '/data-harga',
            buildQueryParams({ page: newPage, per_page: variantsPaginated.per_page }),
            { preserveScroll: true }
        );
    };

    const handlePageSizeChange = (newSize: number) => {
        router.get('/data-harga', buildQueryParams({ page: 1, per_page: newSize }), {
            preserveScroll: true,
        });
    };

    const handleExportExcel = () => {
        const params = new URLSearchParams();
        const sIso = iddsDateToIso(startVal) || startDate;
        const eIso = iddsDateToIso(endVal) || endDate;
        if (sIso) params.set('start_date', sIso);
        if (eIso) params.set('end_date', eIso);
        selectedVariants.forEach((id) => params.append('variant_id[]', String(id)));
        params.set('export', 'xlsx');
        window.location.href = `/data-harga?${params.toString()}`;
    };

    return (
        <>
            <Head title="Data Harga Harian" />
            <div className="mb-6">
                <h1 className="text-xl sm:text-2xl font-bold text-content-primary">
                    Data Harga Harian
                </h1>
                <p className="text-sm text-content-secondary mt-1">Kabupaten Mojokerto (3516)</p>
            </div>

            {/* Filter Card */}
            <CardPlain className="bg-background-primary border border-stroke-primary rounded-xl p-4 sm:p-6 mb-6 overflow-visible">
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                    <div>
                        <DatePicker
                            label="Tanggal Awal"
                            mode="single"
                            size="md"
                            selected={startVal}
                            onChange={(val: string) => setStartVal(val)}
                            dateFormat="dd/MM/yyyy"
                            placeholder="Pilih tanggal awal"
                            triggerWidth="100%"
                        />
                    </div>

                    <div>
                        <DatePicker
                            label="Tanggal Akhir"
                            mode="single"
                            size="md"
                            selected={endVal}
                            onChange={(val: string) => setEndVal(val)}
                            dateFormat="dd/MM/yyyy"
                            placeholder="Pilih tanggal akhir"
                            triggerWidth="100%"
                        />
                    </div>

                    <div>
                        <SelectDropdown
                            label="Komoditas (Multi-pilih)"
                            options={variantOptions}
                            selected={selectedVariants}
                            onSelect={(vals: any) =>
                                setSelectedVariants(Array.isArray(vals) ? vals : [])
                            }
                            multiple
                            searchable
                            indicator="check"
                            placeholder="Semua Komoditas"
                            width="100%"
                            panelHeight={320}
                        />
                    </div>

                    <div className="flex items-center gap-2">
                        <Button
                            hierarchy="primary"
                            size="md"
                            prefixIcon={<IconSearch size={16} />}
                            onClick={handleFilter}
                            className="flex-1 justify-center"
                        >
                            Tampilkan
                        </Button>
                        <Button
                            hierarchy="secondary"
                            size="md"
                            prefixIcon={<IconRefresh size={16} />}
                            onClick={handleReset}
                        >
                            Reset
                        </Button>
                    </div>
                </div>

                {errorMessages.length > 0 && (
                    <Alert
                        variant="critical"
                        title="Validasi Filter Gagal"
                        className="mt-4"
                        message={
                            <ul className="list-disc pl-4 space-y-0.5 text-sm">
                                {errorMessages.map((msg, i) => (
                                    <li key={i}>{msg}</li>
                                ))}
                            </ul>
                        }
                    />
                )}
            </CardPlain>

            {/* Matrix Table Card */}
            <CardPlain className="bg-background-primary border border-stroke-primary rounded-xl overflow-hidden">
                <div className="p-4 sm:p-5 border-b border-stroke-primary flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-background-secondary">
                    <div className="flex items-center gap-2">
                        <h2 className="text-base font-bold text-content-primary">
                            Hasil Pengecekan Harga
                        </h2>
                        <Badge variant="brand" type="soft" size="sm">
                            {variantsPaginated.total} Komoditas
                        </Badge>
                    </div>

                    {variantsPaginated.total > 0 && latestDates.length > 0 && (
                        <Button
                            hierarchy="primary"
                            size="sm"
                            prefixIcon={<IconDownload size={16} />}
                            onClick={handleExportExcel}
                        >
                            Download Excel (.xlsx)
                        </Button>
                    )}
                </div>

                <div className="overflow-x-auto relative">
                    <table className="w-full text-sm text-left text-content-secondary min-w-max border-collapse">
                        <thead className="text-xs text-content-primary bg-background-tertiary uppercase sticky top-0 z-20">
                            <tr>
                                <th
                                    scope="col"
                                    rowSpan={2}
                                    className="px-4 py-3 text-center border-b border-stroke-primary md:sticky md:left-0 md:z-20 bg-background-tertiary min-w-[52px]"
                                >
                                    No
                                </th>
                                <th
                                    scope="col"
                                    rowSpan={2}
                                    className="px-3 md:px-4 py-3 border-b border-stroke-primary sticky left-0 md:left-[52px] z-20 bg-background-tertiary w-[125px] min-w-[120px] max-w-[130px] md:w-auto md:min-w-[210px] md:max-w-none border-r border-stroke-primary"
                                >
                                    Komoditas
                                </th>
                                <th
                                    scope="col"
                                    rowSpan={2}
                                    className="px-4 py-3 border-b border-stroke-primary md:sticky md:left-[262px] md:z-20 bg-background-tertiary min-w-[80px] border-r border-stroke-primary"
                                >
                                    Satuan
                                </th>

                                {latestDates.map((date) => (
                                    <th
                                        key={date}
                                        scope="col"
                                        colSpan={3}
                                        className="px-4 py-2 text-center border-b border-r border-stroke-primary bg-background-secondary whitespace-nowrap"
                                    >
                                        {formatFullDate(date)}
                                    </th>
                                ))}
                            </tr>
                            <tr>
                                {latestDates.map((date) => (
                                    <th
                                        key={`${date}-sub`}
                                        colSpan={3}
                                        className="p-0 border-b border-r border-stroke-primary bg-background-secondary"
                                    >
                                        <div className="grid grid-cols-3 text-[11px] font-semibold">
                                            <span className="px-3 py-2 text-right min-w-[90px]">
                                                Harga
                                            </span>
                                            <span className="px-3 py-2 text-right min-w-[95px]">
                                                Δ Rp
                                            </span>
                                            <span className="px-3 py-2 text-right min-w-[85px]">
                                                Δ %
                                            </span>
                                        </div>
                                    </th>
                                ))}
                            </tr>
                        </thead>

                        <tbody>
                            {variantsPaginated.data.length > 0 ? (
                                variantsPaginated.data.map((variant, index) => (
                                    <tr
                                        key={variant.id}
                                        className="bg-background-primary border-b border-stroke-primary hover:bg-background-secondary transition-colors"
                                    >
                                        <td className="px-4 py-3 text-center font-medium text-content-primary md:sticky md:left-0 md:z-10 bg-background-primary">
                                            {variantsPaginated.from + index}
                                        </td>
                                        <td className="px-3 md:px-4 py-3 font-semibold text-content-primary text-xs sm:text-sm leading-snug whitespace-normal break-words md:whitespace-nowrap w-[125px] min-w-[120px] max-w-[130px] md:w-auto md:max-w-none sticky left-0 md:left-[52px] z-10 bg-background-primary border-r border-stroke-primary">
                                            {variant.nama}
                                        </td>
                                        <td className="px-4 py-3 text-content-secondary whitespace-nowrap md:sticky md:left-[262px] md:z-10 bg-background-primary border-r border-stroke-primary">
                                            {variant.satuan ?? '-'}
                                        </td>

                                        {latestDates.map((date) => {
                                            const cell = matrix[variant.id]?.[date] ?? {
                                                harga: null,
                                                delta_rp: null,
                                                delta_pct: null,
                                            };
                                            const isUp = (cell.delta_rp ?? 0) > 0;
                                            const isDown = (cell.delta_rp ?? 0) < 0;
                                            const sign = isUp ? '+' : '';
                                            const deltaColor = isUp
                                                ? 'text-content-negative'
                                                : isDown
                                                  ? 'text-content-positive'
                                                  : 'text-content-secondary';

                                            return (
                                                <td
                                                    key={`${variant.id}-${date}`}
                                                    colSpan={3}
                                                    className="p-0 border-r border-stroke-primary"
                                                >
                                                    <div className="grid grid-cols-3 items-center">
                                                        <span className="px-3 py-3 text-right font-bold text-content-primary min-w-[90px]">
                                                            {cell.harga !== null
                                                                ? formatRupiah(cell.harga, false)
                                                                : '-'}
                                                        </span>
                                                        <span
                                                            className={`px-3 py-3 text-right text-xs font-medium min-w-[95px] ${deltaColor}`}
                                                        >
                                                            {cell.harga !== null &&
                                                            cell.delta_rp !== null
                                                                ? `${sign}${formatRupiah(cell.delta_rp, false)}`
                                                                : '-'}
                                                        </span>
                                                        <span
                                                            className={`px-3 py-3 text-right text-xs font-medium min-w-[85px] ${deltaColor}`}
                                                        >
                                                            {cell.harga !== null &&
                                                            cell.delta_pct !== null
                                                                ? `${sign}${formatDecimal(cell.delta_pct, 2)}%`
                                                                : '-'}
                                                        </span>
                                                    </div>
                                                </td>
                                            );
                                        })}
                                    </tr>
                                ))
                            ) : (
                                <tr>
                                    <td
                                        colSpan={3 + latestDates.length * 3}
                                        className="px-6 py-12 text-center text-content-secondary"
                                    >
                                        Data tidak ditemukan untuk filter yang dipilih.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>

                {variantsPaginated.total > 0 && (
                    <div className="p-4 border-t border-stroke-primary bg-background-primary">
                        <Pagination
                            currentPage={variantsPaginated.current_page}
                            totalPages={Math.max(1, variantsPaginated.last_page)}
                            pageSize={variantsPaginated.per_page}
                            pageSizeOptions={[10, 20, 50, 100]}
                            onPageChange={handlePageChange}
                            onPageSizeChange={handlePageSizeChange}
                            fullWidth
                        />
                    </div>
                )}
            </CardPlain>
        </>
    );
}
