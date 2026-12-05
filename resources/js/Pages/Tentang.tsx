import { useState } from 'react';
import { Head, router, usePage } from '@inertiajs/react';
import { Alert, Badge, Button, CardPlain, Divider, Modal } from '@idds/react';
import {
    IconArrowRight,
    IconCertificate,
    IconChartBar,
    IconCircleCheck,
    IconCode,
    IconDownload,
    IconExternalLink,
    IconFileAnalytics,
    IconTable,
    IconTrendingUp,
    IconZoomIn,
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
    const [hakiModalOpen, setHakiModalOpen] = useState(false);

    const handleDownloadHaki = () => {
        const link = document.createElement('a');
        link.href = '/dokumen/HAKI_SIGMA.pdf';
        link.download = 'HAKI_SIGMA.pdf';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    };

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

                        {/* Sertifikat HAKI */}
                        <section className="pt-4 sm:pt-6">
                            <div className="flex flex-wrap items-center justify-between gap-3 mb-4">
                                <div className="flex items-center gap-2.5">
                                    <IconCertificate size={24} className="text-primary-600 shrink-0" />
                                    <h2 className="text-xl font-bold text-content-primary">
                                        Hak Kekayaan Intelektual (HAKI)
                                    </h2>
                                </div>
                                <Badge variant="success" type="soft" size="md" rounded="full">
                                    Terdaftar Resmi — Kemenkumham RI
                                </Badge>
                            </div>

                            <div className="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                                {/* Detail Pencatatan Ciptaan */}
                                <div className="lg:col-span-7 space-y-4">
                                    <p className="text-sm sm:text-base text-content-secondary leading-relaxed">
                                        Aplikasi{' '}
                                        <strong className="text-content-primary">
                                            SIGMA : Sistem Informasi Gejolak Harga
                                        </strong>{' '}
                                        telah memperoleh{' '}
                                        <strong className="text-content-primary">
                                            Surat Pencatatan Ciptaan
                                        </strong>{' '}
                                        dari Direktorat Jenderal Kekayaan Intelektual, Kementerian
                                        Hukum Republik Indonesia.
                                    </p>

                                    <CardPlain className="bg-background-secondary border border-stroke-primary rounded-xl p-4 sm:p-5">
                                        <dl className="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                                            <div>
                                                <dt className="text-xs text-content-tertiary">
                                                    Nomor Pencatatan
                                                </dt>
                                                <dd className="font-bold text-content-primary mt-0.5">
                                                    001614153
                                                </dd>
                                            </div>
                                            <div>
                                                <dt className="text-xs text-content-tertiary">
                                                    Nomor &amp; Tanggal Permohonan
                                                </dt>
                                                <dd className="font-semibold text-content-primary mt-0.5">
                                                    EC002026228480 (12 Nov 2026)
                                                </dd>
                                            </div>
                                            <div>
                                                <dt className="text-xs text-content-tertiary">
                                                    Pencipta &amp; Pemegang Hak Cipta
                                                </dt>
                                                <dd className="font-semibold text-content-primary mt-0.5">
                                                    BPS Kabupaten Mojokerto
                                                </dd>
                                            </div>
                                            <div>
                                                <dt className="text-xs text-content-tertiary">
                                                    Jenis Ciptaan
                                                </dt>
                                                <dd className="font-semibold text-content-primary mt-0.5">
                                                    Program Komputer
                                                </dd>
                                            </div>
                                            <div>
                                                <dt className="text-xs text-content-tertiary">
                                                    Diumumkan Pertama Kali
                                                </dt>
                                                <dd className="font-semibold text-content-primary mt-0.5">
                                                    14 Agustus 2026, Kab. Mojokerto
                                                </dd>
                                            </div>
                                            <div>
                                                <dt className="text-xs text-content-tertiary">
                                                    Jangka Waktu Pelindungan
                                                </dt>
                                                <dd className="font-semibold text-content-primary mt-0.5">
                                                    50 Tahun (HAKI) &amp; MIT License (Kode Sumber)
                                                </dd>
                                            </div>
                                        </dl>
                                    </CardPlain>

                                    <div className="flex flex-wrap items-center gap-3 pt-1">
                                        <Button
                                            hierarchy="primary"
                                            size="md"
                                            prefixIcon={<IconDownload size={18} />}
                                            onClick={handleDownloadHaki}
                                        >
                                            Unduh Sertifikat (.pdf)
                                        </Button>
                                        <Button
                                            hierarchy="secondary"
                                            size="md"
                                            prefixIcon={<IconZoomIn size={18} />}
                                            onClick={() => setHakiModalOpen(true)}
                                        >
                                            Perbesar Pratinjau
                                        </Button>
                                        <Button
                                            hierarchy="link"
                                            size="md"
                                            suffixIcon={<IconExternalLink size={16} />}
                                            onClick={() =>
                                                window.open(
                                                    '/dokumen/HAKI_SIGMA.pdf',
                                                    '_blank',
                                                    'noopener,noreferrer'
                                                )
                                            }
                                        >
                                            Buka PDF
                                        </Button>
                                    </div>
                                </div>

                                {/* Pratinjau Gambar Sertifikat */}
                                <div className="lg:col-span-5">
                                    <CardPlain
                                        onClick={() => setHakiModalOpen(true)}
                                        className="bg-background-secondary border border-stroke-primary rounded-xl p-3 cursor-pointer sigma-card-interactive group"
                                    >
                                        <div className="relative overflow-hidden rounded-lg border border-stroke-primary bg-white">
                                            <img
                                                src="/dokumen/HAKI_SIGMA.jpg"
                                                alt="Surat Pencatatan Ciptaan HAKI SIGMA - BPS Kabupaten Mojokerto"
                                                className="w-full h-auto object-contain transition-transform duration-200 group-hover:scale-[1.02]"
                                                loading="lazy"
                                            />
                                        </div>
                                        <p className="text-xs text-center text-content-secondary mt-2.5 flex items-center justify-center gap-1.5">
                                            <IconZoomIn size={14} />
                                            <span>Klik gambar untuk memperbesar sertifikat</span>
                                        </p>
                                    </CardPlain>
                                </div>
                            </div>
                        </section>

                        <Divider light />

                        {/* Fungsi Utama */}
                        <section className="pt-4 sm:pt-6">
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
                        <section className="pt-4 sm:pt-6">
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

                        {/* Untuk Pengembangan */}
                        <section className="pt-4 sm:pt-6">
                            <CardPlain className="bg-background-secondary border border-stroke-primary rounded-xl p-5 sm:p-6">
                                <div className="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                    <div className="space-y-1.5 max-w-2xl">
                                        <div className="flex items-center gap-2 text-primary-600">
                                            <IconCode size={22} />
                                            <h2 className="text-lg sm:text-xl font-bold text-content-primary">
                                                Untuk Pengembangan (For Developers)
                                            </h2>
                                        </div>
                                        <p className="text-sm text-content-secondary leading-relaxed">
                                            Bagi satuan kerja (satker) atau pengembang yang ingin
                                            mempelajari struktur aplikasi, mereplikasi melalui fork
                                            repository SIGMA, atau mengintegrasikan data SP2KP
                                            Kemendag RI untuk wilayah masing-masing, silakan lihat
                                            panduan instalasi, endpoint API, daftar ID wilayah,
                                            serta ketentuan lisensi MIT dan HAKI.
                                        </p>
                                    </div>
                                    <div className="shrink-0">
                                        <Button
                                            hierarchy="primary"
                                            size="md"
                                            suffixIcon={<IconArrowRight size={18} />}
                                            onClick={() => router.visit('/pengembangan')}
                                        >
                                            Lihat Lebih Lanjut
                                        </Button>
                                    </div>
                                </div>
                            </CardPlain>
                        </section>

                        <Divider light />

                        <footer className="pt-4 sm:pt-6 text-center text-xs sm:text-sm text-content-secondary space-y-1">
                            <p>
                                Dikembangkan oleh{' '}
                                <a
                                    href="https://www.linkedin.com/in/mazizf13/"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="font-bold text-primary-600 hover:underline"
                                >
                                    Mukhamad Aziz Firmansyah
                                </a>{' '}
                                (Asisten Pranata Komputer Maganghub Batch 1, 2026) — Badan Pusat
                                Statistik (BPS) Kabupaten Mojokerto.
                            </p>
                            <p>
                                Antarmuka berbasis{' '}
                                <strong className="text-content-primary">
                                    INA Digital Design System (@idds/react)
                                </strong>{' '}
                                &bull; &copy; {appMeta.currentYear} HAKI No. 001614153 &bull; Kode
                                Sumber Berlisensi MIT.
                            </p>
                        </footer>
                    </div>
                </CardPlain>
            </div>

            <Modal
                open={hakiModalOpen}
                onClose={() => setHakiModalOpen(false)}
                title="Surat Pencatatan Ciptaan (HAKI) — SIGMA"
                size="xl"
            >
                <div className="space-y-4">
                    <div className="overflow-auto max-h-[72vh] rounded-lg border border-stroke-primary bg-white">
                        <img
                            src="/dokumen/HAKI_SIGMA.jpg"
                            alt="Surat Pencatatan Ciptaan HAKI SIGMA"
                            className="w-full h-auto object-contain"
                        />
                    </div>
                    <div className="flex flex-wrap items-center justify-end gap-3">
                        <Button
                            hierarchy="secondary"
                            size="md"
                            onClick={() => setHakiModalOpen(false)}
                        >
                            Tutup
                        </Button>
                        <Button
                            hierarchy="primary"
                            size="md"
                            prefixIcon={<IconDownload size={18} />}
                            onClick={handleDownloadHaki}
                        >
                            Unduh Sertifikat (.pdf)
                        </Button>
                    </div>
                </div>
            </Modal>
        </>
    );
}
