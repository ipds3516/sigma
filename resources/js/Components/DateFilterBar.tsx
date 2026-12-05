import { useState, useEffect } from 'react';
import { router } from '@inertiajs/react';
import { Button, CardPlain, DatePicker } from '@idds/react';
import { IconCalendarEvent, IconRefresh, IconSearch } from '@tabler/icons-react';
import { iddsDateToIso, isoToIddsDate } from '@/utils/formatters';

interface DateFilterBarProps {
    title?: string;
    description: string;
    actionUrl: string;
    currentDate: string | null;
    hasActiveFilter: boolean;
}

/**
 * Bilah filter tanggal reusable berbasis DatePicker IDDS untuk mode pratinjau riwayat (Time Travel).
 */
export default function DateFilterBar({
    title = 'Pratinjau Data Tanggal',
    description,
    actionUrl,
    currentDate,
    hasActiveFilter,
}: DateFilterBarProps) {
    const todayIso = new Date().toISOString().slice(0, 10);
    const [selectedDate, setSelectedDate] = useState<string>(
        isoToIddsDate(currentDate || todayIso)
    );

    useEffect(() => {
        setSelectedDate(isoToIddsDate(currentDate || todayIso));
    }, [currentDate]);

    const handleSubmit = () => {
        const iso = iddsDateToIso(selectedDate);
        if (!iso) return;
        router.get(actionUrl, { date: iso }, { preserveScroll: true });
    };

    const handleReset = () => {
        router.get(actionUrl, {}, { preserveScroll: true });
    };

    return (
        <CardPlain className="mb-6 p-4 sm:p-5 bg-background-primary border border-stroke-primary rounded-xl overflow-visible">
            <div className="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div className="flex items-start gap-3">
                    <div className="hidden sm:flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary-50 text-primary-500">
                        <IconCalendarEvent size={20} />
                    </div>
                    <div>
                        <h3 className="text-sm font-bold text-content-primary">{title}</h3>
                        <p className="text-xs text-content-secondary mt-0.5">{description}</p>
                    </div>
                </div>

                <div className="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                    <div className="w-full sm:w-52">
                        <DatePicker
                            mode="single"
                            size="md"
                            selected={selectedDate}
                            onChange={(val: string) => setSelectedDate(val)}
                            placeholder="Pilih tanggal"
                            dateFormat="dd/MM/yyyy"
                            triggerWidth="100%"
                        />
                    </div>
                    <div className="flex items-center gap-2">
                        <Button
                            hierarchy="primary"
                            size="md"
                            prefixIcon={<IconSearch size={16} />}
                            onClick={handleSubmit}
                            className="flex-1 sm:flex-none justify-center"
                        >
                            Tampilkan
                        </Button>
                        {hasActiveFilter && (
                            <Button
                                hierarchy="secondary"
                                size="md"
                                prefixIcon={<IconRefresh size={16} />}
                                onClick={handleReset}
                                className="flex-1 sm:flex-none justify-center"
                            >
                                Hari Ini
                            </Button>
                        )}
                    </div>
                </div>
            </div>
        </CardPlain>
    );
}
