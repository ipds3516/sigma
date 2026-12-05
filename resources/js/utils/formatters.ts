export const BULAN_NAMES: Record<number, string> = {
    1: 'Januari',
    2: 'Februari',
    3: 'Maret',
    4: 'April',
    5: 'Mei',
    6: 'Juni',
    7: 'Juli',
    8: 'Agustus',
    9: 'September',
    10: 'Oktober',
    11: 'November',
    12: 'Desember',
};

export const ROMAN_WEEKS: Record<number, string> = {
    1: 'I',
    2: 'II',
    3: 'III',
    4: 'IV',
    5: 'V',
};

/**
 * Memformat angka menjadi string mata uang Rupiah (contoh: Rp15.000).
 */
export function formatRupiah(value: number | null | undefined, withPrefix = true): string {
    if (value === null || value === undefined || Number.isNaN(value)) {
        return '-';
    }
    const formatted = new Intl.NumberFormat('id-ID', {
        maximumFractionDigits: 0,
    }).format(Math.round(value));
    return withPrefix ? `Rp${formatted}` : formatted;
}

/**
 * Memformat angka desimal sesuai lokal Indonesia (koma sebagai pemisah desimal).
 */
export function formatDecimal(value: number | null | undefined, digits = 2): string {
    if (value === null || value === undefined || Number.isNaN(value)) {
        return '-';
    }
    return new Intl.NumberFormat('id-ID', {
        minimumFractionDigits: digits,
        maximumFractionDigits: digits,
    }).format(value);
}

/**
 * Mengurai string tanggal (YYYY-MM-DD atau ISO timestamp) secara aman.
 */
function parseSafeDate(dateInput: string): Date | null {
    if (!dateInput) return null;
    const d = dateInput.includes('T')
        ? new Date(dateInput)
        : new Date(`${dateInput}T00:00:00`);
    return Number.isNaN(d.getTime()) ? null : d;
}

/**
 * Memformat tanggal ringkas untuk label grafik dan keterangan singkat (contoh: 26 Nov).
 */
export function formatShortDate(isoDate: string): string {
    const d = parseSafeDate(isoDate);
    if (!d) return isoDate || '-';
    return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
}

/**
 * Memformat tanggal lengkap untuk header tabel dan ringkasan harian (contoh: 26 Nov 2026).
 */
export function formatFullDate(isoDate: string): string {
    const d = parseSafeDate(isoDate);
    if (!d) return isoDate || '-';
    return d.toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
}

/**
 * Mengonversi format tanggal ISO ('yyyy-MM-dd') ke format DatePicker IDDS ('dd/MM/yyyy').
 */
export function isoToIddsDate(isoDate: string | null | undefined): string {
    if (!isoDate) return '';
    const parts = isoDate.split('-');
    if (parts.length !== 3) return '';
    return `${parts[2]}/${parts[1]}/${parts[0]}`;
}

/**
 * Mengonversi format DatePicker IDDS ('dd/MM/yyyy') kembali ke format ISO ('yyyy-MM-dd').
 */
export function iddsDateToIso(iddsDate: string | null | undefined): string {
    if (!iddsDate) return '';
    const parts = iddsDate.split('/');
    if (parts.length !== 3) return '';
    return `${parts[2]}-${parts[1].padStart(2, '0')}-${parts[0].padStart(2, '0')}`;
}

/**
 * Memetakan status peringatan harga ('Siaga', 'Waspada', 'Aman') ke varian Badge IDDS.
 */
export function getWarningBadgeVariant(level: string): 'error' | 'warning' | 'success' | 'neutral' {
    if (level === 'Siaga') return 'error';
    if (level === 'Waspada') return 'warning';
    if (level === 'Aman') return 'success';
    return 'neutral';
}
