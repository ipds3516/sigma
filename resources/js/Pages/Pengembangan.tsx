import { useState } from 'react';
import { Head, router } from '@inertiajs/react';
import {
    Alert,
    Badge,
    Button,
    CardPlain,
    Divider,
    TabHorizontal,
    Table,
    type Column,
} from '@idds/react';
import {
    IconArrowLeft,
    IconBrandGithub,
    IconCertificate,
    IconCode,
    IconCopy,
    IconCheck,
    IconDatabase,
    IconGitBranch,
    IconPlugConnected,
    IconTerminal2,
    IconUserCode,
} from '@tabler/icons-react';

interface RegionCodeRow {
    kode_provinsi: string;
    kode_kab_kota: string;
    nama: string;
    peran: string;
}

interface BulogIdRow {
    key_name: string;
    variant_id: number;
    nama: string;
    het: string;
}

interface ArtisanCmdRow {
    command: string;
    fungsi: string;
    jadwal: string;
}

const REGION_CODES: RegionCodeRow[] = [
    {
        kode_provinsi: '35',
        kode_kab_kota: '3516',
        nama: 'Kabupaten Mojokerto',
        peran: 'Wilayah Utama (seluruh varian aktif)',
    },
    {
        kode_provinsi: '35',
        kode_kab_kota: '3515',
        nama: 'Kabupaten Sidoarjo',
        peran: 'Pembanding Bulog & IPH',
    },
    {
        kode_provinsi: '35',
        kode_kab_kota: '3517',
        nama: 'Kabupaten Jombang',
        peran: 'Pembanding Bulog & IPH',
    },
    {
        kode_provinsi: '35',
        kode_kab_kota: '3576',
        nama: 'Kota Mojokerto',
        peran: 'Pembanding Bulog & IPH',
    },
];

const BULOG_IDS: BulogIdRow[] = [
    { key_name: 'premium', variant_id: 7, nama: 'Beras Premium', het: 'Rp14.900 / kg' },
    { key_name: 'medium', variant_id: 6, nama: 'Beras Medium', het: 'Rp13.500 / kg' },
    { key_name: 'sphp', variant_id: 8, nama: 'Beras SPHP Bulog', het: 'Rp12.500 / kg' },
    { key_name: 'minyakita', variant_id: 47, nama: 'Minyakita', het: 'Rp15.700 / liter' },
];

const ARTISAN_COMMANDS: ArtisanCmdRow[] = [
    {
        command: 'php artisan db:seed',
        fungsi: 'Inisialisasi wilayah (3516, 3515, 3517, 3576), ikon, & data awal',
        jadwal: 'Sekali saat setup',
    },
    {
        command: 'php artisan sp2kp:sync-variants',
        fungsi: 'Sinkronisasi daftar master komoditas/varian dari API SP2KP',
        jadwal: 'Bulanan (0 0 1 * *)',
    },
    {
        command: 'php artisan bulog:init',
        fungsi: 'Inisialisasi mapping ID & HET komoditas Bulog',
        jadwal: 'Sekali saat setup',
    },
    {
        command: 'php artisan sp2kp:sync-prices',
        fungsi: 'Sinkronisasi harga harian SP2KP (skip Sabtu & Minggu)',
        jadwal: 'Harian (0 6,7,9 * * *)',
    },
    {
        command: 'php artisan sp2kp:import-prices --start=2026-01-01',
        fungsi: 'Import data harga historis berdasarkan rentang tanggal',
        jadwal: 'Manual / sesuai kebutuhan',
    },
    {
        command: 'php artisan sp2kp:backfill-bulog --days=30',
        fungsi: 'Backfill harga 30 hari komoditas Bulog di wilayah pembanding',
        jadwal: 'Manual / sesuai kebutuhan',
    },
];

function CodeBlock({ code }: { code: string }) {
    const [copied, setCopied] = useState(false);

    const handleCopy = () => {
        navigator.clipboard?.writeText(code);
        setCopied(true);
        setTimeout(() => setCopied(false), 1800);
    };

    return (
        <div className="relative rounded-xl border border-stroke-primary bg-background-secondary p-4 font-mono text-xs sm:text-sm text-content-primary overflow-x-auto">
            <div className="absolute top-2.5 right-2.5">
                <Button
                    hierarchy="tertiary"
                    size="sm"
                    onClick={handleCopy}
                    prefixIcon={copied ? <IconCheck size={14} /> : <IconCopy size={14} />}
                >
                    {copied ? 'Disalin' : 'Salin'}
                </Button>
            </div>
            <pre className="pr-20 whitespace-pre leading-relaxed">{code}</pre>
        </div>
    );
}

export default function Pengembangan() {
    const [activeTab, setActiveTab] = useState<string>('setup');

    const regionColumns: Column[] = [
        {
            header: 'Kode Provinsi',
            accessor: 'kode_provinsi',
            render: (row: RegionCodeRow) => (
                <Badge variant="neutral" type="soft" size="sm">
                    {row.kode_provinsi}
                </Badge>
            ),
        },
        {
            header: 'Kode Kab/Kota (ID)',
            accessor: 'kode_kab_kota',
            render: (row: RegionCodeRow) => (
                <Badge variant="brand" type="soft" size="sm">
                    {row.kode_kab_kota}
                </Badge>
            ),
        },
        { header: 'Nama Wilayah', accessor: 'nama' },
        { header: 'Peran di SIGMA', accessor: 'peran' },
    ];

    const bulogColumns: Column[] = [
        {
            header: 'Key',
            accessor: 'key_name',
            render: (row: BulogIdRow) => (
                <code className="text-xs font-semibold text-primary-600">{row.key_name}</code>
            ),
        },
        {
            header: 'Variant ID Lokal',
            accessor: 'variant_id',
            render: (row: BulogIdRow) => (
                <Badge variant="neutral" type="soft" size="sm">
                    {row.variant_id}
                </Badge>
            ),
        },
        { header: 'Komoditas', accessor: 'nama' },
        { header: 'HET Resmi (Zona 1)', accessor: 'het' },
    ];

    const commandColumns: Column[] = [
        {
            header: 'Perintah Artisan',
            accessor: 'command',
            render: (row: ArtisanCmdRow) => (
                <code className="text-xs font-semibold text-primary-600 whitespace-nowrap">
                    {row.command}
                </code>
            ),
        },
        { header: 'Fungsi', accessor: 'fungsi' },
        {
            header: 'Jadwal',
            accessor: 'jadwal',
            render: (row: ArtisanCmdRow) => (
                <Badge variant="info" type="soft" size="sm">
                    {row.jadwal}
                </Badge>
            ),
        },
    ];

    return (
        <>
            <Head title="Panduan Pengembangan & Integrasi API" />
            <div className="w-full space-y-6">
                <div className="flex flex-wrap items-center justify-between gap-3">
                    <Button
                        hierarchy="secondary"
                        size="md"
                        prefixIcon={<IconArrowLeft size={16} />}
                        onClick={() => router.visit('/tentang')}
                    >
                        Kembali ke Tentang SIGMA
                    </Button>
                    <Button
                        hierarchy="primary"
                        size="md"
                        prefixIcon={<IconBrandGithub size={18} />}
                        onClick={() =>
                            window.open(
                                'https://github.com/ipds3516/sigma',
                                '_blank',
                                'noopener,noreferrer'
                            )
                        }
                    >
                        Fork / Buka GitHub
                    </Button>
                </div>

                <CardPlain className="bg-background-primary border border-stroke-primary rounded-xl overflow-hidden">
                    <div className="bg-gradient-to-r from-[#ec7303] to-[#c15100] px-6 sm:px-8 py-7 text-white">
                        <div className="flex flex-wrap items-center gap-2 mb-2.5">
                            <Badge variant="warning" type="soft" size="sm" rounded="full">
                                For Developers
                            </Badge>
                            <Badge variant="info" type="soft" size="sm" rounded="full">
                                INA Digital Design System
                            </Badge>
                            <Badge variant="success" type="soft" size="sm" rounded="full">
                                MIT License &amp; HAKI
                            </Badge>
                        </div>
                        <h1 className="text-2xl sm:text-3xl font-bold text-white">
                            Panduan Pengembangan &amp; Integrasi API SIGMA
                        </h1>
                        <p className="text-white/90 text-sm sm:text-base mt-1.5 max-w-3xl">
                            Dokumentasi teknis untuk developer atau instansi yang ingin mem-fork
                            repository, membangun antarmuka dengan INA Digital Design System, atau
                            mengintegrasikan API SP2KP Kemendag RI.
                        </p>
                    </div>

                    <div className="p-6 sm:p-8 space-y-6">
                        <div className="overflow-x-auto pb-1">
                            <TabHorizontal
                                variant="button-brand"
                                value={activeTab}
                                onChange={setActiveTab}
                                items={[
                                    { value: 'setup', label: 'Fork & Setup' },
                                    { value: 'api', label: 'Integrasi API SP2KP & ID' },
                                    { value: 'license', label: 'Lisensi (HAKI & MIT)' },
                                ]}
                            />
                        </div>

                        {activeTab === 'setup' && (
                            <div className="space-y-6">
                                <section className="space-y-3">
                                    <div className="flex items-center gap-2 text-primary-600">
                                        <IconGitBranch size={20} />
                                        <h2 className="text-lg font-bold text-content-primary">
                                            1. Prasyarat &amp; Standar Desain
                                        </h2>
                                    </div>
                                    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                                        {[
                                            { label: 'PHP & Backend', value: 'PHP >= 8.5 • Laravel 13.44' },
                                            { label: 'Design System', value: 'INA Digital (@idds/react)' },
                                            { label: 'Frontend & Admin', value: 'React 19 • Filament 5.12' },
                                            { label: 'Database', value: 'MySQL / MariaDB / SQLite' },
                                        ].map((item) => (
                                            <CardPlain
                                                key={item.label}
                                                className="bg-background-secondary border border-stroke-primary rounded-xl p-4"
                                            >
                                                <span className="text-xs text-content-tertiary block">
                                                    {item.label}
                                                </span>
                                                <span className="text-sm font-bold text-content-primary mt-1 block">
                                                    {item.value}
                                                </span>
                                            </CardPlain>
                                        ))}
                                    </div>
                                </section>

                                <Divider light />

                                <section className="space-y-3">
                                    <div className="flex items-center gap-2 text-primary-600">
                                        <IconCode size={20} />
                                        <h2 className="text-lg font-bold text-content-primary">
                                            2. Fork Repository &amp; Instalasi Lokal
                                        </h2>
                                    </div>
                                    <p className="text-sm text-content-secondary">
                                        Disarankan untuk melakukan{' '}
                                        <strong className="text-content-primary">Fork</strong>{' '}
                                        terlebih dahulu dari{' '}
                                        <a
                                            href="https://github.com/ipds3516/sigma"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            className="text-primary-600 font-semibold hover:underline"
                                        >
                                            github.com/ipds3516/sigma
                                        </a>{' '}
                                        ke akun GitHub instansi/pribadi Anda, lalu clone dari hasil
                                        fork tersebut:
                                    </p>
                                    <CodeBlock
                                        code={`# 1. Klik tombol "Fork" di https://github.com/ipds3516/sigma
# 2. Clone dari repository hasil fork Anda
git clone https://github.com/<username-anda>/sigma.git
cd sigma

composer install
npm install

cp .env.example .env
php artisan key:generate`}
                                    />
                                </section>

                                <section className="space-y-3">
                                    <div className="flex items-center gap-2 text-primary-600">
                                        <IconDatabase size={20} />
                                        <h2 className="text-lg font-bold text-content-primary">
                                            3. Konfigurasi Database &amp; Sinkronisasi Awal
                                        </h2>
                                    </div>
                                    <p className="text-sm text-content-secondary">
                                        Atur <code className="font-semibold">DB_CONNECTION</code>,{' '}
                                        <code className="font-semibold">DB_DATABASE</code>,{' '}
                                        <code className="font-semibold">DB_USERNAME</code>, dan{' '}
                                        <code className="font-semibold">DB_PASSWORD</code> di{' '}
                                        <code className="font-semibold">.env</code>, lalu jalankan:
                                    </p>
                                    <CodeBlock
                                        code={`php artisan migrate
php artisan db:seed
php artisan storage:link

# Sinkronisasi master komoditas & data awal dari API SP2KP
php artisan sp2kp:sync-variants
php artisan bulog:init
php artisan sp2kp:sync-prices

# Build aset frontend atau jalankan server development
npm run build
composer dev`}
                                    />
                                </section>
                            </div>
                        )}

                        {activeTab === 'api' && (
                            <div className="space-y-6">
                                <Alert
                                    variant="info"
                                    title="Tanpa API Key / Token Khusus"
                                    message="SIGMA mengambil data langsung dari API publik SP2KP Kementerian Perdagangan RI (api-sp2kp.kemendag.go.id). Pengembang cukup menyesuaikan ID wilayah (kode_provinsi & kode_kab_kota) sesuai daerah masing-masing."
                                />

                                <section className="space-y-3">
                                    <div className="flex items-center gap-2 text-primary-600">
                                        <IconPlugConnected size={20} />
                                        <h2 className="text-lg font-bold text-content-primary">
                                            Endpoint API SP2KP Kemendag RI
                                        </h2>
                                    </div>

                                    <div className="grid grid-cols-1 lg:grid-cols-2 gap-4">
                                        <CardPlain className="bg-background-secondary border border-stroke-primary rounded-xl p-4 space-y-2">
                                            <Badge variant="success" type="soft" size="sm">
                                                GET — Master Varian
                                            </Badge>
                                            <p className="font-mono text-xs break-all font-semibold text-content-primary">
                                                https://api-sp2kp.kemendag.go.id/master/api/variant
                                            </p>
                                            <p className="text-xs text-content-secondary">
                                                Query: <code>take=9999</code>,{' '}
                                                <code>tipe_komoditas_id=1</code>,{' '}
                                                <code>is_public=true</code>. Menghasilkan{' '}
                                                <code>sp2kp_variant_id</code>, nama, satuan, dan
                                                komoditas.
                                            </p>
                                        </CardPlain>

                                        <CardPlain className="bg-background-secondary border border-stroke-primary rounded-xl p-4 space-y-2">
                                            <Badge variant="brand" type="soft" size="sm">
                                                POST (Multipart) — Harga Harian
                                            </Badge>
                                            <p className="font-mono text-xs break-all font-semibold text-content-primary">
                                                https://api-sp2kp.kemendag.go.id/report/api/average-price/export-variant-daily-json
                                            </p>
                                            <p className="text-xs text-content-secondary">
                                                Payload: <code>start_date</code>,{' '}
                                                <code>end_date</code>, <code>level=3</code>,{' '}
                                                <code>variant_id</code>, <code>kode_provinsi</code>,{' '}
                                                <code>kode_kab_kota</code>,{' '}
                                                <code>skip_sat_sun=true</code>,{' '}
                                                <code>tipe_komoditas=1</code>.
                                            </p>
                                        </CardPlain>
                                    </div>
                                </section>

                                <Divider light />

                                <section className="space-y-3">
                                    <h3 className="text-base font-bold text-content-primary">
                                        Daftar ID Wilayah yang Digunakan (BPS / SP2KP)
                                    </h3>
                                    <CardPlain className="bg-background-primary border border-stroke-primary rounded-xl p-4 overflow-hidden">
                                        <Table
                                            columns={regionColumns}
                                            data={REGION_CODES}
                                            rowKey="kode_kab_kota"
                                            showPagination={false}
                                            showSearch={false}
                                            striped
                                        />
                                    </CardPlain>
                                </section>

                                <section className="space-y-3">
                                    <h3 className="text-base font-bold text-content-primary">
                                        ID Varian Komoditas Khusus Bulog
                                    </h3>
                                    <CardPlain className="bg-background-primary border border-stroke-primary rounded-xl p-4 overflow-hidden">
                                        <Table
                                            columns={bulogColumns}
                                            data={BULOG_IDS}
                                            rowKey="key_name"
                                            showPagination={false}
                                            showSearch={false}
                                            striped
                                        />
                                    </CardPlain>
                                </section>

                                <section className="space-y-3">
                                    <div className="flex items-center gap-2 text-primary-600">
                                        <IconTerminal2 size={20} />
                                        <h3 className="text-base font-bold text-content-primary">
                                            Perintah Artisan Sinkronisasi &amp; Cron Job
                                        </h3>
                                    </div>
                                    <CardPlain className="bg-background-primary border border-stroke-primary rounded-xl p-4 overflow-hidden">
                                        <Table
                                            columns={commandColumns}
                                            data={ARTISAN_COMMANDS}
                                            rowKey="command"
                                            showPagination={false}
                                            showSearch={false}
                                            striped
                                        />
                                    </CardPlain>
                                </section>
                            </div>
                        )}

                        {activeTab === 'license' && (
                            <div className="space-y-6">
                                <div className="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <CardPlain className="bg-background-secondary border border-stroke-primary rounded-xl p-5 space-y-3">
                                        <div className="flex items-center gap-2 text-primary-600">
                                            <IconUserCode size={22} />
                                            <h3 className="text-base font-bold text-content-primary">
                                                Pembuat &amp; Pengembang
                                            </h3>
                                        </div>
                                        <div className="space-y-1 text-sm">
                                            <p className="font-bold text-content-primary text-base">
                                                <a
                                                    href="https://www.linkedin.com/in/mazizf13/"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    className="text-primary-600 hover:underline"
                                                >
                                                    Mukhamad Aziz Firmansyah
                                                </a>
                                            </p>
                                            <p className="text-content-secondary">
                                                Asisten Pranata Komputer Maganghub Batch 1 (2026)
                                            </p>
                                            <p className="text-content-secondary">
                                                Badan Pusat Statistik (BPS) Kabupaten Mojokerto
                                            </p>
                                        </div>
                                    </CardPlain>

                                    <CardPlain className="bg-background-secondary border border-stroke-primary rounded-xl p-5 space-y-3">
                                        <div className="flex items-center gap-2 text-primary-600">
                                            <IconCertificate size={22} />
                                            <h3 className="text-base font-bold text-content-primary">
                                                Perlindungan HAKI &amp; Lisensi MIT
                                            </h3>
                                        </div>
                                        <div className="space-y-2 text-sm text-content-secondary leading-relaxed">
                                            <p>
                                                <strong className="text-content-primary">
                                                    HAKI (DJKI Kemenkumham RI):
                                                </strong>{' '}
                                                Surat Pencatatan Ciptaan No.{' '}
                                                <strong>001614153</strong> atas nama{' '}
                                                <strong>BPS Kabupaten Mojokerto</strong> (berlaku 50
                                                tahun).
                                            </p>
                                            <p>
                                                <strong className="text-content-primary">
                                                    MIT License:
                                                </strong>{' '}
                                                Kode sumber bebas di-clone, dimodifikasi, dan
                                                diadaptasi untuk daerah/instansi lain dengan tetap
                                                mencantumkan atribusi hak cipta &amp; pembuat.
                                            </p>
                                        </div>
                                    </CardPlain>
                                </div>

                                <Alert
                                    variant="caution"
                                    title="Ketentuan Penggunaan & Atribusi"
                                    message="Pengembang yang mem-fork atau menggunakan ulang kode sumber di bawah lisensi MIT wajib mempertahankan pemberitahuan hak cipta serta atribusi pembuat (Mukhamad Aziz Firmansyah — BPS Kabupaten Mojokerto), dan tidak diperkenankan menggunakan nama, logo, atau identitas resmi BPS Kabupaten Mojokerto tanpa izin tertulis."
                                />
                            </div>
                        )}
                    </div>
                </CardPlain>
            </div>
        </>
    );
}
