import { Head, usePage } from '@inertiajs/react';
import { Alert, Badge, CardPlain, Divider } from '@idds/react';
import {
    IconChartBar,
    IconCircleCheck,
    IconFileAnalytics,
    IconTable,
    IconTrendingUp,
} from '@tabler/icons-react';
import type { PageProps } from '@/types/sigma';

const FEATURES = [
    {
        title: 'Dasbor & Perubahan Harga',
        description:
            'Menampilkan daftar komoditas yang mengalami gejolak harga harian secara real-time, diklasifikasikan ke dalam status Siaga, Waspada, atau Aman.',
        icon: <IconTrendingUp size={22} />,
    },
    {
        title: 'Laporan Khusus Bulog',
        description:
            'Pemantauan khusus terhadap harga Beras dan Minyakita. Dilengkapi komparasi Harga Eceran Tertinggi (HET) serta perbandingan tren dengan wilayah tetangga (Sidoarjo, Jombang).',
        icon: <IconFileAnalytics size={22} />,
    },
    {
        title: 'Analisis IPH Mingguan',
        description:
            'Menyajikan evaluasi Indeks Perkembangan Harga (IPH) mingguan untuk mengidentifikasi komoditas utama yang sedang menjadi pendorong (penyumbang) inflasi daerah.',
        icon: <IconChartBar size={22} />,
    },
    {
        title: 'Data Harga Historis',
        description:
            'Menyediakan rekam jejak fluktuasi harga dalam bentuk matriks data harian. Memudahkan pencarian historis komoditas tertentu serta bisa diekspor ke dalam format CSV.',
        icon: <IconTable size={22} />,
    },
];

export default function Tentang() {
    const { appMeta } = usePage<PageProps>().props;

    return (
        <>
            <Head title="Tentang SIGMA" />
            <div className="w-full">
                <CardPlain className="bg-background-primary border border-stroke-primary rounded-xl overflow-hidden">
                    {/* Hero Banner */}
                    <div className="bg-gradient-to-r from-[#ec7303] to-[#c15100] px-6 sm:px-8 py-8 sm:py-10 text-white text-center">
                        <div className="flex justify-center mb-3">
                            <Badge variant="warning" type="soft" size="md" rounded="full">
                                BPS Kabupaten Mojokerto
                            </Badge>
                        </div>
                        <h1 className="text-2xl sm:text-3xl font-bold mb-2 text-white">
                            Sistem Informasi Gejolak Monitoring Harga (SIGMA)
                        </h1>
                        <p className="text-white/90 text-sm sm:text-base">
                            Badan Pusat Statistik (BPS) Kabupaten Mojokerto
                        </p>
                    </div>

                    <div className="p-6 sm:p-8 space-y-8">
                        {/* Latar Belakang */}
                        <section>
                            <h2 className="text-xl font-bold text-content-primary mb-3">
                                Latar Belakang
                            </h2>
                            <div className="space-y-3 text-sm sm:text-base text-content-secondary leading-relaxed">
                                <p>
                                    <strong className="text-content-primary">SIGMA</strong>{' '}
                                    dikembangkan oleh Badan Pusat Statistik (BPS) Kabupaten
                                    Mojokerto sebagai wujud komitmen dan dukungan penuh terhadap
                                    upaya pemerintah daerah dalam memantau, menganalisis, serta
                                    memitigasi fluktuasi harga bahan kebutuhan pokok masyarakat
                                    secara tepat waktu (<em>real-time</em>) dan akurat.
                                </p>
                                <p>
                                    Melalui integrasi data harian dari SP2KP (Sistem Pemantauan
                                    Pasar dan Kebutuhan Pokok), SIGMA memberikan kemudahan bagi Tim
                                    Pengendalian Inflasi Daerah (TPID) dan pembuat kebijakan untuk
                                    mendeteksi gejolak harga sejak dini dan merumuskan langkah
                                    strategis demi menjaga stabilitas inflasi di Kabupaten
                                    Mojokerto.
                                </p>
                            </div>
                        </section>

                        <Divider light />

                        {/* Fungsi Utama */}
                        <section>
                            <h2 className="text-xl font-bold text-content-primary mb-4">
                                Fungsi Utama
                            </h2>
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                {FEATURES.map((feat) => (
                                    <CardPlain
                                        key={feat.title}
                                        className="bg-primary-50/50 border border-stroke-primary rounded-xl p-5"
                                    >
                                        <div className="flex items-center gap-2.5 mb-2 text-primary-600">
                                            {feat.icon}
                                            <h3 className="text-base font-bold text-content-primary">
                                                {feat.title}
                                            </h3>
                                        </div>
                                        <p className="text-sm text-content-secondary leading-relaxed">
                                            {feat.description}
                                        </p>
                                    </CardPlain>
                                ))}
                            </div>
                        </section>

                        <Divider light />

                        {/* Early Warning System */}
                        <section>
                            <h2 className="text-xl font-bold text-content-primary mb-2">
                                Sistem Peringatan Dini (Early Warning System)
                            </h2>
                            <p className="text-sm sm:text-base text-content-secondary mb-4">
                                Untuk mempermudah pemantauan, SIGMA mengklasifikasikan tingkat
                                gejolak harga komoditas harian ke dalam 3 status berdasarkan
                                persentase perubahannya (kenaikan maupun penurunan):
                            </p>

                            <div className="space-y-3">
                                <Alert
                                    variant="critical"
                                    title="Siaga (Merah)"
                                    message={
                                        <span>
                                            Diberikan jika terjadi lonjakan atau anjlok harga{' '}
                                            <strong>&ge; 3,0%</strong> dalam sehari. Mengindikasikan
                                            perlunya perhatian dan intervensi segera.
                                        </span>
                                    }
                                />
                                <Alert
                                    variant="caution"
                                    title="Waspada (Kuning)"
                                    message={
                                        <span>
                                            Diberikan jika terjadi perubahan harga sebesar{' '}
                                            <strong>1,0% &ndash; 2,9%</strong>. Mengindikasikan
                                            adanya pergerakan pasar yang cukup mencolok namun masih
                                            bisa ditoleransi.
                                        </span>
                                    }
                                />
                                <Alert
                                    variant="success"
                                    title="Aman (Hijau)"
                                    icon={<IconCircleCheck size={20} />}
                                    message={
                                        <span>
                                            Diberikan jika perubahan harga kurang dari{' '}
                                            <strong>1,0%</strong>. Fluktuasi ini dianggap wajar
                                            sebagai dinamika pasar sehari-hari.
                                        </span>
                                    }
                                />
                            </div>
                        </section>

                        <Divider light />

                        <footer className="text-center text-xs sm:text-sm text-content-secondary">
                            <p>
                                Dikembangkan oleh Badan Pusat Statistik (BPS) Kabupaten Mojokerto
                                untuk mendukung program penanganan inflasi daerah.
                            </p>
                            <p className="mt-1">
                                &copy; {appMeta.currentYear} Hak Cipta Dilindungi Undang-Undang.
                            </p>
                        </footer>
                    </div>
                </CardPlain>
            </div>
        </>
    );
}
