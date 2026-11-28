import '@idds/react/index.css';
import '../css/app.css';

import type { ReactNode } from 'react';
import { createRoot } from 'react-dom/client';
import { createInertiaApp } from '@inertiajs/react';
import { ToastProvider } from '@idds/react';
import AppLayout from '@/Layouts/AppLayout';

// Set SIGMA Orange brand theme (controlled via CSS variables in app.css for seamless Light/Dark mode)
document.documentElement.setAttribute('data-brand', 'sigma-orange');

const appName = 'SIGMA - Sistem Informasi Gejolak Monitoring Harga';
const pages = import.meta.glob('./Pages/**/*.tsx', { eager: true }) as Record<
    string,
    { default: React.ComponentType<any> & { layout?: (page: ReactNode) => ReactNode } }
>;

createInertiaApp({
    title: (title) => (title ? `${title} - SIGMA` : appName),
    resolve: (name) => {
        const page = pages[`./Pages/${name}.tsx`];
        if (!page) {
            throw new Error(`Page not found: ./Pages/${name}.tsx`);
        }
        // Persistent Layout: Sidebar, Header, Bottom Nav, and ThemeToggle stay mounted across navigation
        page.default.layout =
            page.default.layout || ((p: ReactNode) => <AppLayout>{p}</AppLayout>);
        return page;
    },
    setup({ el, App, props }) {
        createRoot(el).render(
            <ToastProvider>
                <App {...props} />
            </ToastProvider>
        );
    },
    progress: {
        delay: 300,
        color: '#ec7303',
    },
});
