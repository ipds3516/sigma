import { useEffect, useState } from 'react';
import { Head } from '@inertiajs/react';
import { Alert, Badge, CardPlain, Divider, TabHorizontal } from '@idds/react';
import {
    IconAlertCircle,
    IconAlertTriangle,
    IconCircleCheck,
} from '@tabler/icons-react';
import CommodityVolatilityCard from '@/Components/CommodityVolatilityCard';
import DateFilterBar from '@/Components/DateFilterBar';
import EmptyStateCard from '@/Components/EmptyStateCard';
import type { VolatilityItem } from '@/types/sigma';
import { formatFullDate } from '@/utils/formatters';

interface PerubahanHargaProps {
    siaga: VolatilityItem[];
    waspada: VolatilityItem[];
    aman: VolatilityItem[];
    latestDateStr: string | null;
    selectedDate: string | null;
}

export default function PerubahanHarga({
    siaga,
    waspada,
    aman,
    latestDateStr,
    selectedDate,
}: PerubahanHargaProps) {
    const [activeTab, setActiveTab] = useState<string>('semua');

    useEffect(() => {
        const hash = window.location.hash.replace('#', '');
        if (['siaga', 'waspada', 'aman'].includes(hash)) {
            setActiveTab(hash);
        }
    }, []);

    const groups = [
        {
            id: 'siaga',
            title: 'Kelompok Siaga',
            desc: 'Pergerakan harga sangat signifikan, butuh perhatian segera.',
            items: siaga,
            badgeVariant: 'error' as const,
            iconBg: 'bg-negative-100 text-negative-600',
            icon: <IconAlertCircle size={22} />,
        },
        {
            id: 'waspada',
            title: 'Kelompok Waspada',
            desc: 'Terdapat pergerakan harga yang cukup mencolok.',
            items: waspada,
            badgeVariant: 'warning' as const,
            iconBg: 'bg-warning-100 text-warning-600',
            icon: <IconAlertTriangle size={22} />,
        },
        {
            id: 'aman',
            title: 'Kelompok Aman (Ada Perubahan)',
            desc: 'Harga mengalami perubahan namun masih dalam batas wajar/normal.',
            items: aman,
            badgeVariant: 'success' as const,
            iconBg: 'bg-positive-100 text-positive-600',
            icon: <IconCircleCheck size={22} />,
        },
    ];

    const visibleGroups =
        activeTab === 'semua' ? groups : groups.filter((g) => g.id === activeTab);

    return (
        <>
            <Head title="Perubahan Harga Komoditas" />
            <DateFilterBar
                description="Pilih tanggal untuk melihat daftar perubahan harga."
                actionUrl="/perubahan-harga"
                currentDate={selectedDate ?? latestDateStr}
                hasActiveFilter={Boolean(selectedDate)}
            />

            <div className="mb-6">
                <h1 className="text-xl sm:text-2xl font-bold text-content-primary">
                    Perubahan Harga Komoditas
                </h1>
                <p className="text-sm text-content-secondary mt-1">
                    Menampilkan komoditas yang mengalami pergerakan harga{' '}
                    {latestDateStr ? (
                        <>
                            pada tanggal{' '}
                            <strong className="text-content-primary">
                                {formatFullDate(latestDateStr)}
                            </strong>
                        </>
                    ) : (
                        'hari ini'
                    )}
                </p>
            </div>

            {/* Panduan Ambang Batas (IDDS Alert) */}
            <Alert
                variant="info"
                title="Panduan Klasifikasi Gejolak Harga (Ambang Batas)"
                className="mb-6"
                message={
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-3 mt-2">
                        <div className="flex flex-col gap-1">
                            <div>
                                <Badge variant="error" type="fill" size="sm">
                                    Siaga (Merah)
                                </Badge>
                            </div>
                            <p className="text-xs sm:text-sm">
                                Perubahan <strong>&ge; 3,0%</strong> (Naik/Turun). Menandakan
                                gejolak harga sangat tajam.
                            </p>
                        </div>
                        <div className="flex flex-col gap-1">
                            <div>
                                <Badge variant="warning" type="fill" size="sm">
                                    Waspada (Kuning)
                                </Badge>
                            </div>
                            <p className="text-xs sm:text-sm">
                                Perubahan <strong>1,0% &ndash; 2,9%</strong>. Menandakan
                                pergerakan cukup mencolok.
                            </p>
                        </div>
                        <div className="flex flex-col gap-1">
                            <div>
                                <Badge variant="success" type="fill" size="sm">
                                    Aman (Hijau)
                                </Badge>
                            </div>
                            <p className="text-xs sm:text-sm">
                                Perubahan <strong>&lt; 1,0%</strong>. Fluktuasi ringan dalam
                                batas wajar pasar.
                            </p>
                        </div>
                    </div>
                }
            />

            {!latestDateStr ? (
                <EmptyStateCard
                    title="Belum ada data tersedia"
                    description="Belum ada data pergerakan harga untuk dianalisis."
                />
            ) : (
                <>
                    <div className="mb-6 overflow-x-auto pb-1">
                        <TabHorizontal
                            variant="button-brand"
                            value={activeTab}
                            onChange={setActiveTab}
                            items={[
                                {
                                    value: 'semua',
                                    label: `Semua (${siaga.length + waspada.length + aman.length})`,
                                },
                                { value: 'siaga', label: `Siaga (${siaga.length})` },
                                { value: 'waspada', label: `Waspada (${waspada.length})` },
                                { value: 'aman', label: `Aman (${aman.length})` },
                            ]}
                        />
                    </div>

                    <div className="space-y-10">
                        {visibleGroups.map((group) => (
                            <section key={group.id} id={group.id}>
                                <div className="flex items-center justify-between gap-3 mb-4">
                                    <div className="flex items-center gap-3">
                                        <div
                                            className={`h-11 w-11 rounded-lg flex items-center justify-center shrink-0 ${group.iconBg}`}
                                        >
                                            {group.icon}
                                        </div>
                                        <div>
                                            <div className="flex items-center gap-2">
                                                <h2 className="text-lg sm:text-xl font-bold text-content-primary">
                                                    {group.title}
                                                </h2>
                                                <Badge
                                                    variant={group.badgeVariant}
                                                    type="soft"
                                                    size="sm"
                                                >
                                                    {group.items.length}
                                                </Badge>
                                            </div>
                                            <p className="text-xs sm:text-sm text-content-secondary">
                                                {group.desc}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div className="my-5">
                                    <Divider light />
                                </div>

                                {group.items.length > 0 ? (
                                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                                        {group.items.map((item, idx) => (
                                            <CommodityVolatilityCard
                                                key={item.variant_id ?? idx}
                                                item={item}
                                            />
                                        ))}
                                    </div>
                                ) : (
                                    <CardPlain className="bg-background-primary border border-stroke-primary rounded-xl p-8 text-center">
                                        <p className="text-sm text-content-secondary">
                                            Tidak ada komoditas dalam status tersebut saat ini.
                                        </p>
                                    </CardPlain>
                                )}
                            </section>
                        ))}
                    </div>
                </>
            )}
        </>
    );
}
