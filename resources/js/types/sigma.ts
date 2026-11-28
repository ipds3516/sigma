export interface AppMeta {
    latestDateStr: string | null;
    latestDateFormatted: string | null;
    realLatestDateStr: string | null;
    isTimeTravelMode: boolean;
    isDataNotYetAvailable: boolean;
    latestSync: {
        started_at_formatted: string | null;
        status: string;
    } | null;
    currentYear: number;
    currentPath: string;
}

export interface PageProps {
    appMeta: AppMeta;
    errors?: Record<string, string>;
    [key: string]: unknown;
}

export type WarningLevel = 'Aman' | 'Waspada' | 'Siaga';

export interface VolatilityItem {
    variant_id: number;
    variant_name: string;
    unit: string;
    current_price: number;
    previous_price: number;
    previous_date: string;
    delta_price: number;
    percentage_change: number;
    direction: 'Naik' | 'Turun' | 'Stabil' | string;
    warning_level: WarningLevel;
    icon_path?: string | null;
    icon_url?: string | null;
}

export interface EarlyWarningSummary {
    Aman: number;
    Waspada: number;
    Siaga: number;
}

export interface TrendSeriesItem {
    variant_name: string;
    history: Array<{
        date: string;
        price: number | null;
    }>;
}

export interface TrendData {
    dates?: string[];
    trends?: TrendSeriesItem[];
}

export interface InsightItem {
    variant_name: string;
    description: string;
    severity: 'danger' | 'success' | 'warning' | 'info' | string;
    icon: 'up' | 'down' | 'volatile' | 'stable' | string;
}

export interface Region {
    id: number;
    kode_provinsi?: string;
    kode_kab_kota: string;
    nama: string;
    is_primary?: boolean;
}

export interface IphCommodity {
    id?: number;
    nama_komoditas: string;
    andil: number;
    harga?: number | null;
    urutan?: number;
}

export interface IphRecord {
    id: number;
    region_id: number;
    tahun: number;
    bulan: number;
    minggu: number;
    perubahan_iph: number;
    ranking_nasional?: number | null;
    ranking_se_jawa?: number | null;
    ranking_jawa_timur?: number | null;
    keterangan?: string | null;
    commodities?: IphCommodity[];
}

export interface IphData {
    has_data: boolean;
    current?: IphRecord | null;
    previous?: IphRecord | null;
    change?: number | null;
}

export interface IphComparisonItem {
    region: Region;
    is_primary: boolean;
    has_data: boolean;
    iph: IphRecord | null;
}

export interface IphTrendData {
    dates: string[];
    series: Array<{
        name: string;
        data: Array<number | null>;
    }>;
}

export interface IphAnalyticalRow {
    key: string;
    tahun: number;
    bulan: number;
    minggu: number;
    regions: Record<string, number | undefined>;
    commodities: IphCommodity[];
    ranking_nasional?: number | null;
    ranking_se_jawa?: number | null;
    ranking_jawa_timur?: number | null;
}

export interface VariantItem {
    id: number;
    nama: string;
    satuan: string | null;
}

export interface PriceMatrixCell {
    harga: number | null;
    delta_rp: number | null;
    delta_pct: number | null;
}

export interface BulogSummaryItem {
    key: string;
    name: string;
    current_price: number;
    previous_price: number;
    delta: number;
    status: string;
    color: string;
    het: number;
    is_above_het: boolean;
}

export interface BulogChartSeries {
    name: string;
    data: Array<number | null>;
}

export interface BulogComparisonRow {
    key: string;
    nama: string;
    het: number;
    regions: Record<
        string,
        {
            nama_region: string;
            harga: number | null;
            is_above_het: boolean;
        }
    >;
}
