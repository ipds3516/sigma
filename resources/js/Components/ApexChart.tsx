import { useEffect, useRef } from 'react';
import ApexCharts, { type ApexOptions } from 'apexcharts';

export interface ApexChartProps {
    options: ApexOptions;
    series: ApexOptions['series'];
    type?: 'line' | 'area' | 'bar' | 'pie' | 'donut' | 'radialBar' | 'scatter' | 'bubble' | 'heatmap';
    height?: number | string;
    className?: string;
}

/**
 * Wrapper komponen ApexCharts yang otomatis menyesuaikan tema Light/Dark IDDS
 * serta ukuran kontainer saat jendela browser berpindah layar (monitor / Smart TV).
 */
export default function ApexChart({
    options,
    series,
    type = 'line',
    height = 320,
    className = 'w-full',
}: ApexChartProps) {
    const containerRef = useRef<HTMLDivElement | null>(null);
    const chartRef = useRef<ApexCharts | null>(null);

    useEffect(() => {
        const el = containerRef.current;
        if (!el) return;

        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';

        const mergedOptions: ApexOptions = {
            ...options,
            series,
            chart: {
                type,
                height,
                fontFamily: 'Inter, ui-sans-serif, system-ui, sans-serif',
                background: 'transparent',
                toolbar: { show: false },
                zoom: { enabled: false },
                ...options.chart,
            },
            theme: {
                mode: isDark ? 'dark' : 'light',
                ...options.theme,
            },
            tooltip: {
                theme: isDark ? 'dark' : 'light',
                ...options.tooltip,
            },
        };

        const chart = new ApexCharts(el, mergedOptions);
        chart.render();
        chartRef.current = chart;

        const observer = new MutationObserver(() => {
            const darkNow = document.documentElement.getAttribute('data-theme') === 'dark';
            const mode = darkNow ? 'dark' : 'light';
            chartRef.current?.updateOptions({
                theme: { mode },
                tooltip: {
                    ...options.tooltip,
                    theme: mode,
                },
            });
        });

        observer.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['data-theme'],
        });

        let resizeTimer: number | undefined;
        const resizeObserver = new ResizeObserver(() => {
            window.clearTimeout(resizeTimer);
            resizeTimer = window.setTimeout(() => {
                window.dispatchEvent(new Event('resize'));
            }, 120);
        });
        resizeObserver.observe(el);

        return () => {
            window.clearTimeout(resizeTimer);
            resizeObserver.disconnect();
            observer.disconnect();
            chart.destroy();
            chartRef.current = null;
        };
    }, [options, series, type, height]);

    return <div ref={containerRef} className={className} />;
}
