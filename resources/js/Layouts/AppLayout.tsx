import { useState, type ReactNode } from 'react';
import { Head, router, usePage } from '@inertiajs/react';
import {
    Badge,
    Button,
    Divider,
    List,
    ListItem,
    ListItemButton,
    ListItemIcon,
    ListItemText,
    ThemeToggle,
} from '@idds/react';
import {
    IconAlertTriangle,
    IconChartBar,
    IconCheck,
    IconClock,
    IconFileAnalytics,
    IconHome,
    IconInfoCircle,
    IconMenu2,
    IconTable,
    IconTrendingUp,
} from '@tabler/icons-react';
import type { PageProps } from '@/types/sigma';

interface NavItem {
    label: string;
    shortLabel: string;
    href: string;
    icon: ReactNode;
    match: (path: string) => boolean;
}

const NAV_ITEMS: NavItem[] = [
    {
        label: 'Dashboard',
        shortLabel: 'Beranda',
        href: '/',
        icon: <IconHome size={20} />,
        match: (path) => path === '/',
    },
    {
        label: 'Perubahan Harga',
        shortLabel: 'Gejolak',
        href: '/perubahan-harga',
        icon: <IconTrendingUp size={20} />,
        match: (path) => path.startsWith('/perubahan-harga'),
    },
    {
        label: 'Laporan Bulog',
        shortLabel: 'Bulog',
        href: '/laporan-bulog',
        icon: <IconFileAnalytics size={20} />,
        match: (path) => path.startsWith('/laporan-bulog'),
    },
    {
        label: 'Data Harga',
        shortLabel: 'Harga',
        href: '/data-harga',
        icon: <IconTable size={20} />,
        match: (path) => path.startsWith('/data-harga'),
    },
    {
        label: 'IPH',
        shortLabel: 'IPH',
        href: '/iph',
        icon: <IconChartBar size={20} />,
        match: (path) => path.startsWith('/iph'),
    },
    {
        label: 'Tentang Sigma',
        shortLabel: 'Tentang',
        href: '/tentang',
        icon: <IconInfoCircle size={20} />,
        match: (path) => path.startsWith('/tentang'),
    },
];

interface AppLayoutProps {
    title?: string;
    breadcrumbLabel?: string;
    children: ReactNode;
}

/**
 * Layout utama aplikasi SIGMA (Persistent Layout Inertia):
 * menyediakan sticky sidebar pada desktop, fixed bottom navigation bar pada mobile/tablet,
 * header status sinkronisasi data, serta pengalih tema Light/Dark Mode.
 */
export default function AppLayout({ title, children }: AppLayoutProps) {
    const { appMeta } = usePage<PageProps>().props;
    const [desktopSidebarOpen, setDesktopSidebarOpen] = useState(true);

    const handleNavigate = (href: string) => {
        router.visit(href);
    };

    const handlePrefetch = (href: string) => {
        router.prefetch(href, {}, { cacheFor: '30s' });
    };

    return (
        <div className="min-h-screen flex bg-background-secondary text-content-primary">
            <Head title={title} />

            {/* Desktop Sticky Sidebar */}
            {desktopSidebarOpen && (
                <aside className="hidden lg:flex w-64 shrink-0 flex-col bg-background-primary border-r border-stroke-primary sticky top-0 h-screen">
                    <div className="px-5 py-5 flex items-center gap-3">
                        <img
                            src="/sigma.svg"
                            alt="SIGMA Logo"
                            className="w-9 h-9 rounded-lg shadow-xs shrink-0"
                        />
                        <div className="min-w-0">
                            <h1 className="text-xl font-extrabold text-primary-600 tracking-tight leading-none">
                                SIGMA
                            </h1>
                            <p className="text-[11px] text-content-secondary mt-1 truncate">
                                BPS Kab. Mojokerto
                            </p>
                        </div>
                    </div>

                    <Divider light />

                    <nav className="flex-1 overflow-y-auto py-2" aria-label="Navigasi Utama">
                        <List className="px-2 py-2 space-y-1">
                            {NAV_ITEMS.map((item) => {
                                const isActive = item.match(appMeta.currentPath);
                                return (
                                    <ListItem key={item.href} className="p-0">
                                        <ListItemButton
                                            onClick={() => handleNavigate(item.href)}
                                            onMouseEnter={() => handlePrefetch(item.href)}
                                            className={`w-full rounded-lg px-3 py-2.5 flex items-center gap-3 cursor-pointer sigma-nav-btn ${
                                                isActive ? 'sigma-nav-btn--active font-semibold' : ''
                                            }`}
                                        >
                                            <ListItemIcon
                                                className={
                                                    isActive
                                                        ? 'text-white'
                                                        : 'text-current'
                                                }
                                            >
                                                {item.icon}
                                            </ListItemIcon>
                                            <ListItemText primary={item.label} />
                                        </ListItemButton>
                                    </ListItem>
                                );
                            })}
                        </List>
                    </nav>

                    <Divider light />

                    <div className="p-4 text-xs text-center text-content-secondary">
                        &copy; {appMeta.currentYear} BPS Kab. Mojokerto
                    </div>
                </aside>
            )}

            {/* Main Content Shell */}
            <div className="flex-1 flex flex-col min-w-0">
                {/* Top Header */}
                <header className="sticky top-0 z-30 bg-background-primary border-b border-stroke-primary px-4 sm:px-6 lg:px-8 py-3.5">
                    <div className="flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div className="flex items-center justify-between gap-3">
                            <div className="flex items-center gap-3 min-w-0">
                                {/* Desktop Sidebar Toggle */}
                                <div className="hidden lg:block shrink-0">
                                    <Button
                                        hierarchy="tertiary"
                                        size="sm"
                                        onClick={() => setDesktopSidebarOpen((v) => !v)}
                                        aria-label="Toggle sidebar"
                                        prefixIcon={<IconMenu2 size={20} />}
                                    />
                                </div>

                                {/* Mobile/Tablet Brand Logo */}
                                <img
                                    src="/sigma.svg"
                                    alt="SIGMA Logo"
                                    className="lg:hidden w-8 h-8 rounded-lg shadow-xs shrink-0"
                                />

                                <div className="min-w-0">
                                    <h2 className="text-base sm:text-lg lg:text-xl font-bold text-content-primary truncate">
                                        Sistem Informasi Gejolak Monitoring Harga
                                    </h2>
                                    <p className="text-xs sm:text-sm text-content-secondary truncate">
                                        Kabupaten Mojokerto (3516)
                                    </p>
                                </div>
                            </div>

                            {/* Theme Toggle on Mobile */}
                            <div className="md:hidden shrink-0">
                                <ThemeToggle size="sm" />
                            </div>
                        </div>

                        <div className="flex flex-wrap items-center justify-between md:justify-end gap-3">
                            <div className="flex flex-col items-start md:items-end gap-1">
                                {appMeta.latestDateFormatted ? (
                                    <div className="flex flex-wrap items-center gap-2">
                                        <Badge
                                            variant={
                                                appMeta.isTimeTravelMode
                                                    ? 'info'
                                                    : appMeta.isDataNotYetAvailable
                                                      ? 'warning'
                                                      : 'success'
                                            }
                                            type="soft"
                                            size="md"
                                            prefixIcon={
                                                appMeta.isTimeTravelMode ? (
                                                    <IconClock size={14} />
                                                ) : appMeta.isDataNotYetAvailable ? (
                                                    <IconAlertTriangle size={14} />
                                                ) : (
                                                    <IconCheck size={14} />
                                                )
                                            }
                                        >
                                            Data tanggal: {appMeta.latestDateFormatted}
                                        </Badge>

                                        {appMeta.isTimeTravelMode && (
                                            <Badge variant="brand" type="fill" size="sm">
                                                Mode Riwayat Aktif
                                            </Badge>
                                        )}
                                    </div>
                                ) : (
                                    <Badge variant="error" type="soft" size="md">
                                        Data tidak tersedia
                                    </Badge>
                                )}

                                {appMeta.isDataNotYetAvailable && (
                                    <span className="text-xs text-warning-600 font-medium">
                                        Data terbaru hari ini belum tersedia di SP2KP.
                                    </span>
                                )}

                                {appMeta.latestSync?.started_at_formatted && (
                                    <span className="text-[11px] text-content-tertiary">
                                        Sinkronisasi SP2KP: {appMeta.latestSync.started_at_formatted}{' '}
                                        ({appMeta.latestSync.status})
                                    </span>
                                )}
                            </div>

                            {/* Theme Toggle on Tablet & Desktop */}
                            <div className="hidden md:block shrink-0">
                                <ThemeToggle size="sm" />
                            </div>
                        </div>
                    </div>
                </header>

                {/* Page Body */}
                <main className="flex-1 w-full p-4 sm:p-6 lg:p-8 2xl:px-10 pb-24 lg:pb-8">
                    <div key={appMeta.currentPath} className="sigma-page-enter">
                        {children}
                    </div>
                </main>
            </div>

            {/* Mobile & Tablet Fixed Bottom Navigation Bar */}
            <nav
                aria-label="Navigasi Bawah"
                className="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-background-primary border-t border-stroke-primary shadow-lg"
            >
                <div className="grid grid-cols-6 max-w-xl mx-auto">
                    {NAV_ITEMS.map((item) => {
                        const isActive = item.match(appMeta.currentPath);
                        return (
                            <button
                                key={item.href}
                                type="button"
                                onClick={() => handleNavigate(item.href)}
                                onMouseEnter={() => handlePrefetch(item.href)}
                                onTouchStart={() => handlePrefetch(item.href)}
                                className={`relative flex flex-col items-center justify-center py-2 px-1 gap-1 transition-colors cursor-pointer ${
                                    isActive
                                        ? 'text-primary-600 font-semibold'
                                        : 'text-content-secondary hover:text-content-primary'
                                }`}
                            >
                                {isActive && (
                                    <span className="absolute top-0 left-2 right-2 h-0.5 rounded-full bg-primary-500" />
                                )}
                                <span className="shrink-0">{item.icon}</span>
                                <span className="text-[10px] leading-tight truncate max-w-full">
                                    {item.shortLabel}
                                </span>
                            </button>
                        );
                    })}
                </div>
            </nav>
        </div>
    );
}
