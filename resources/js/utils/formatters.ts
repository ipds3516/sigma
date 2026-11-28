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

export function formatRupiah(value: number | null | undefined, withPrefix = true): string {
    if (value === null || value === undefined || Number.isNaN(value)) {
        return '-';
    }
    const formatted = new Intl.NumberFormat('id-ID', {
        maximumFractionDigits: 0,
    }).format(Math.round(value));
    return withPrefix ? `Rp${formatted}` : formatted;
}

export function formatDecimal(value: number | null | undefined, digits = 2): string {
    if (value === null || value === undefined || Number.isNaN(value)) {
        return '-';
    }
    return new Intl.NumberFormat('id-ID', {
        minimumFractionDigits: digits,
        maximumFractionDigits: digits,
    }).format(value);
}

function parseSafeDate(dateInput: string): Date | null {
    if (!dateInput) return null;
    const d = dateInput.includes('T')
        ? new Date(dateInput)
        : new Date(`${dateInput}T00:00:00`);
    return Number.isNaN(d.getTime()) ? null : d;
}

export function formatShortDate(isoDate: string): string {
    const d = parseSafeDate(isoDate);
    if (!d) return isoDate || '-';
    return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
}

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
 * Convert ISO 'yyyy-MM-dd' to IDDS DatePicker default 'dd/MM/yyyy'
 */
export function isoToIddsDate(isoDate: string | null | undefined): string {
    if (!isoDate) return '';
    const parts = isoDate.split('-');
    if (parts.length !== 3) return '';
    return `${parts[2]}/${parts[1]}/${parts[0]}`;
}

/**
 * Convert IDDS DatePicker 'dd/MM/yyyy' to ISO 'yyyy-MM-dd'
 */
export function iddsDateToIso(iddsDate: string | null | undefined): string {
    if (!iddsDate) return '';
    const parts = iddsDate.split('/');
    if (parts.length !== 3) return '';
    return `${parts[2]}-${parts[1].padStart(2, '0')}-${parts[0].padStart(2, '0')}`;
}

export function getWarningBadgeVariant(level: string): 'error' | 'warning' | 'success' | 'neutral' {
    if (level === 'Siaga') return 'error';
    if (level === 'Waspada') return 'warning';
    if (level === 'Aman') return 'success';
    return 'neutral';
}
