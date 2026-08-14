<?php

namespace Database\Seeders;

use App\Models\IphIndex;
use App\Models\Region;
use App\Models\Variant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IphIndexSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $regions = Region::query()
                ->whereIn('kode_kab_kota', ['3515', '3516', '3517', '3576'])
                ->pluck('id', 'kode_kab_kota');

            $data = [
            [
                'region' => '3576',
                'tahun' => 2025,
                'bulan' => 10,
                'minggu' => 1,
                'perubahan_iph' => 0.91,
                'status' => null,
                'commodities' => [
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.3809,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.3273,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => 0.1345,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2025,
                'bulan' => 10,
                'minggu' => 1,
                'perubahan_iph' => 0.65,
                'status' => null,
                'commodities' => [
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.4564,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.4178,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.1524,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2025,
                'bulan' => 10,
                'minggu' => 1,
                'perubahan_iph' => 0.37,
                'status' => null,
                'commodities' => [
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.381,
                ],
                [
                    'nama' => 'BERAS',
                    'andil' => 0.0264,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.0151,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2025,
                'bulan' => 10,
                'minggu' => 1,
                'perubahan_iph' => -0.52,
                'status' => null,
                'commodities' => [
                [
                    'nama' => 'BERAS',
                    'andil' => -1.0722,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.2679,
                ],
                [
                    'nama' => 'GULA PASIR',
                    'andil' => -0.135,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2025,
                'bulan' => 10,
                'minggu' => 2,
                'perubahan_iph' => 0.82,
                'status' => 'NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.3974,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => 0.2143,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.1303,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2025,
                'bulan' => 10,
                'minggu' => 2,
                'perubahan_iph' => 0.47,
                'status' => 'NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.381,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => 0.0949,
                ],
                [
                    'nama' => 'BERAS',
                    'andil' => 0.0264,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2025,
                'bulan' => 10,
                'minggu' => 2,
                'perubahan_iph' => 0.34,
                'status' => 'NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.371,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.3253,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.1298,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2025,
                'bulan' => 10,
                'minggu' => 2,
                'perubahan_iph' => -0.65,
                'status' => 'TURUN',
                'commodities' => [
                [
                    'nama' => 'BERAS',
                    'andil' => -1.0722,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.2604,
                ],
                [
                    'nama' => 'GULA PASIR',
                    'andil' => -0.135,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2025,
                'bulan' => 10,
                'minggu' => 3,
                'perubahan_iph' => 0.93,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.4334,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => 0.3203,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.0965,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2025,
                'bulan' => 10,
                'minggu' => 3,
                'perubahan_iph' => -0.55,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'BERAS',
                    'andil' => -1.0722,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.2378,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.1422,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2025,
                'bulan' => 10,
                'minggu' => 3,
                'perubahan_iph' => 0.53,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.381,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => 0.2153,
                ],
                [
                    'nama' => 'BERAS',
                    'andil' => 0.0164,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2025,
                'bulan' => 10,
                'minggu' => 3,
                'perubahan_iph' => -0.58,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.4474,
                ],
                [
                    'nama' => 'DAGING SAPI',
                    'andil' => -0.1083,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => -0.1029,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2025,
                'bulan' => 10,
                'minggu' => 4,
                'perubahan_iph' => 0.99,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.4618,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => 0.3878,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.1484,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2025,
                'bulan' => 10,
                'minggu' => 4,
                'perubahan_iph' => 0.57,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.3807,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => 0.2765,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.0113,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2025,
                'bulan' => 10,
                'minggu' => 4,
                'perubahan_iph' => -0.68,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'BERAS',
                    'andil' => -1.0722,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.2167,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.17,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2025,
                'bulan' => 10,
                'minggu' => 4,
                'perubahan_iph' => -0.74,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.4658,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.1459,
                ],
                [
                    'nama' => 'DAGING SAPI',
                    'andil' => -0.1083,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2025,
                'bulan' => 10,
                'minggu' => 5,
                'perubahan_iph' => 0.88,
                'status' => 'NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.4436,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => 0.4341,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.1848,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2025,
                'bulan' => 10,
                'minggu' => 5,
                'perubahan_iph' => 0.59,
                'status' => 'NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.38,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => 0.3118,
                ],
                [
                    'nama' => 'MIE KERING INSTANT',
                    'andil' => 0.0116,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2025,
                'bulan' => 10,
                'minggu' => 5,
                'perubahan_iph' => -0.54,
                'status' => 'TURUN',
                'commodities' => [
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.456,
                ],
                [
                    'nama' => 'DAGING SAPI',
                    'andil' => -0.1083,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.0998,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2025,
                'bulan' => 10,
                'minggu' => 5,
                'perubahan_iph' => -0.88,
                'status' => 'TURUN',
                'commodities' => [
                [
                    'nama' => 'BERAS',
                    'andil' => -1.0722,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.3622,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.2102,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2025,
                'bulan' => 11,
                'minggu' => 1,
                'perubahan_iph' => 1.58,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'BERAS',
                    'andil' => 1.5107,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => 0.1427,
                ],
                [
                    'nama' => 'MINYAK GORENG',
                    'andil' => 0.0436,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2025,
                'bulan' => 11,
                'minggu' => 1,
                'perubahan_iph' => 0.98,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'BERAS',
                    'andil' => 0.7847,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => 0.4041,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.0927,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2025,
                'bulan' => 11,
                'minggu' => 1,
                'perubahan_iph' => -0.08,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.489,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => -0.0943,
                ],
                [
                    'nama' => 'BAWANG PUTIH',
                    'andil' => -0.0705,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2025,
                'bulan' => 11,
                'minggu' => 1,
                'perubahan_iph' => -0.52,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.4183,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.4182,
                ],
                [
                    'nama' => 'BERAS',
                    'andil' => -0.1684,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2025,
                'bulan' => 11,
                'minggu' => 2,
                'perubahan_iph' => 1.77,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'BERAS',
                    'andil' => 1.5571,
                ],
                [
                    'nama' => 'MINYAK GORENG',
                    'andil' => 0.1776,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => 0.1416,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2025,
                'bulan' => 11,
                'minggu' => 2,
                'perubahan_iph' => -0.01,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.4568,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => -0.1825,
                ],
                [
                    'nama' => 'BAWANG PUTIH',
                    'andil' => -0.044,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2025,
                'bulan' => 11,
                'minggu' => 2,
                'perubahan_iph' => -0.18,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.2957,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.186,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.0497,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2025,
                'bulan' => 11,
                'minggu' => 2,
                'perubahan_iph' => -0.59,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.4283,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.4037,
                ],
                [
                    'nama' => 'BERAS',
                    'andil' => -0.1684,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2025,
                'bulan' => 11,
                'minggu' => 3,
                'perubahan_iph' => 2.3,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'BERAS',
                    'andil' => 2.0196,
                ],
                [
                    'nama' => 'MINYAK GORENG',
                    'andil' => 0.2199,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => 0.1434,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2025,
                'bulan' => 11,
                'minggu' => 3,
                'perubahan_iph' => 0.11,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.3911,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.1736,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.1465,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2025,
                'bulan' => 11,
                'minggu' => 3,
                'perubahan_iph' => -0.1,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.2465,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.1994,
                ],
                [
                    'nama' => 'TEPUNG TERIGU',
                    'andil' => -0.026,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2025,
                'bulan' => 11,
                'minggu' => 3,
                'perubahan_iph' => -0.44,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.3277,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.3238,
                ],
                [
                    'nama' => 'BERAS',
                    'andil' => -0.1684,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2025,
                'bulan' => 11,
                'minggu' => 4,
                'perubahan_iph' => 2.52,
                'status' => 'NAIK',
                'commodities' => [
                [
                    'nama' => 'BERAS',
                    'andil' => 2.1988,
                ],
                [
                    'nama' => 'MINYAK GORENG',
                    'andil' => 0.2483,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => 0.1446,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2025,
                'bulan' => 11,
                'minggu' => 4,
                'perubahan_iph' => 0.24,
                'status' => 'NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.3421,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.2713,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.1518,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2025,
                'bulan' => 11,
                'minggu' => 4,
                'perubahan_iph' => -0.01,
                'status' => 'TURUN',
                'commodities' => [
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.2766,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.1502,
                ],
                [
                    'nama' => 'TEPUNG TERIGU',
                    'andil' => -0.0286,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2025,
                'bulan' => 11,
                'minggu' => 4,
                'perubahan_iph' => -0.13,
                'status' => 'TURUN',
                'commodities' => [
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.1922,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.1738,
                ],
                [
                    'nama' => 'BERAS',
                    'andil' => -0.1684,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2025,
                'bulan' => 12,
                'minggu' => 1,
                'perubahan_iph' => 3.32,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 2.329,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.6726,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.3211,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2025,
                'bulan' => 12,
                'minggu' => 1,
                'perubahan_iph' => 3.03,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 2.1491,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.5422,
                ],
                [
                    'nama' => 'BERAS',
                    'andil' => 0.2604,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2025,
                'bulan' => 12,
                'minggu' => 1,
                'perubahan_iph' => 2.95,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 2.5446,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.3237,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.3066,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2025,
                'bulan' => 12,
                'minggu' => 1,
                'perubahan_iph' => 0.72,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.3729,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.2886,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.1379,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2025,
                'bulan' => 12,
                'minggu' => 2,
                'perubahan_iph' => 4.63,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 3.099,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.7339,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.6514,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2025,
                'bulan' => 12,
                'minggu' => 2,
                'perubahan_iph' => 4.22,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 3.163,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.7402,
                ],
                [
                    'nama' => 'BERAS',
                    'andil' => 0.2448,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2025,
                'bulan' => 12,
                'minggu' => 2,
                'perubahan_iph' => 3.96,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 3.2384,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.4993,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.3237,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2025,
                'bulan' => 12,
                'minggu' => 2,
                'perubahan_iph' => 0.72,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.5724,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.3012,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.1291,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2025,
                'bulan' => 12,
                'minggu' => 3,
                'perubahan_iph' => 4.8,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 3.0942,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.7544,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.6384,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2025,
                'bulan' => 12,
                'minggu' => 3,
                'perubahan_iph' => 4.41,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 3.3285,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.7506,
                ],
                [
                    'nama' => 'BERAS',
                    'andil' => 0.2396,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2025,
                'bulan' => 12,
                'minggu' => 3,
                'perubahan_iph' => 3.61,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 2.9641,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.3793,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.3237,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2025,
                'bulan' => 12,
                'minggu' => 3,
                'perubahan_iph' => 0.27,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.5562,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.2801,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.1089,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2025,
                'bulan' => 12,
                'minggu' => 4,
                'perubahan_iph' => 4.45,
                'status' => 'NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 2.928,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.7669,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.5361,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2025,
                'bulan' => 12,
                'minggu' => 4,
                'perubahan_iph' => 4.24,
                'status' => 'NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 3.2019,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.7127,
                ],
                [
                    'nama' => 'BERAS',
                    'andil' => 0.2378,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2025,
                'bulan' => 12,
                'minggu' => 4,
                'perubahan_iph' => 3.17,
                'status' => 'NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 2.7831,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.3237,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.2422,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2025,
                'bulan' => 12,
                'minggu' => 4,
                'perubahan_iph' => 0.3,
                'status' => 'NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.614,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.3007,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.1021,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 1,
                'minggu' => 1,
                'perubahan_iph' => 0.64,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.399,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.1999,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.1913,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 1,
                'minggu' => 1,
                'perubahan_iph' => -0.98,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.6817,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.1877,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.1518,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 1,
                'minggu' => 1,
                'perubahan_iph' => -2.08,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.0233,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.7671,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.5383,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 1,
                'minggu' => 1,
                'perubahan_iph' => -2.68,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.1598,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.9267,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.743,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 1,
                'minggu' => 2,
                'perubahan_iph' => 0.64,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.399,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.1999,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.1913,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 1,
                'minggu' => 2,
                'perubahan_iph' => -1.46,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.0388,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.2716,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.1877,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 1,
                'minggu' => 2,
                'perubahan_iph' => -3.01,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.2859,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.889,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.827,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 1,
                'minggu' => 2,
                'perubahan_iph' => -3.17,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -2.0044,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.8321,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.4642,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 1,
                'minggu' => 3,
                'perubahan_iph' => 0.62,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.399,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.1999,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.1913,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 1,
                'minggu' => 3,
                'perubahan_iph' => -1.91,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.3529,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.3305,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.2546,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 1,
                'minggu' => 3,
                'perubahan_iph' => -3.2,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.3948,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.8772,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.8638,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 1,
                'minggu' => 3,
                'perubahan_iph' => -3.44,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -2.1808,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.8621,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.4309,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 1,
                'minggu' => 4,
                'perubahan_iph' => 0.62,
                'status' => 'NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.399,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.1999,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.1913,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 1,
                'minggu' => 4,
                'perubahan_iph' => -2.24,
                'status' => 'TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.5899,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.3665,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.3193,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 1,
                'minggu' => 4,
                'perubahan_iph' => -3.32,
                'status' => 'TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.4689,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.8858,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.8521,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 1,
                'minggu' => 4,
                'perubahan_iph' => -3.41,
                'status' => 'TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -2.1137,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.8336,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.4611,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 2,
                'minggu' => 1,
                'perubahan_iph' => 4.24,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 4.2402,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.2268,
                ],
                [
                    'nama' => 'BAWANG PUTIH',
                    'andil' => 0.1208,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 2,
                'minggu' => 1,
                'perubahan_iph' => 2.61,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 2.8727,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.0804,
                ],
                [
                    'nama' => 'GULA PASIR',
                    'andil' => 0.008,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 2,
                'minggu' => 1,
                'perubahan_iph' => 2.57,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 2.2273,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.3455,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.3263,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 2,
                'minggu' => 1,
                'perubahan_iph' => 0.05,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.1019,
                ],
                [
                    'nama' => 'UDANG BASAH',
                    'andil' => 0.0921,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 2,
                'minggu' => 2,
                'perubahan_iph' => 3.06,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 2.2671,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.6833,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.3319,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 2,
                'minggu' => 2,
                'perubahan_iph' => 2.43,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 2.4351,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.2762,
                ],
                [
                    'nama' => 'MIE KERING INSTANT',
                    'andil' => 0.0038,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 2,
                'minggu' => 2,
                'perubahan_iph' => 2.33,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 3.1022,
                ],
                [
                    'nama' => 'TAHU MENTAH',
                    'andil' => 0.5962,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.5289,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 2,
                'minggu' => 2,
                'perubahan_iph' => 0.43,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.2802,
                ],
                [
                    'nama' => 'UDANG BASAH',
                    'andil' => 0.0966,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.0747,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 2,
                'minggu' => 3,
                'perubahan_iph' => 3.45,
                'status' => 'NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 2.4022,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.8113,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.3964,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 2,
                'minggu' => 3,
                'perubahan_iph' => 3.14,
                'status' => 'NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 2.8863,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.5302,
                ],
                [
                    'nama' => 'UDANG BASAH',
                    'andil' => 0.0011,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 2,
                'minggu' => 3,
                'perubahan_iph' => 2.5,
                'status' => 'NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 3.3471,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.7489,
                ],
                [
                    'nama' => 'TAHU MENTAH',
                    'andil' => 0.7435,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 2,
                'minggu' => 3,
                'perubahan_iph' => 1.1,
                'status' => 'NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.5754,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.3117,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.1149,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 2,
                'minggu' => 4,
                'perubahan_iph' => 3.73,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 2.5258,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.828,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.4567,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 2,
                'minggu' => 4,
                'perubahan_iph' => 3.71,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 3.0068,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.7104,
                ],
                [
                    'nama' => 'DAGING SAPI',
                    'andil' => 0.1119,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 2,
                'minggu' => 4,
                'perubahan_iph' => 2.18,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 3.3724,
                ],
                [
                    'nama' => 'TAHU MENTAH',
                    'andil' => 0.8833,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.6004,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 2,
                'minggu' => 4,
                'perubahan_iph' => 1.96,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.966,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.6331,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.1525,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 3,
                'minggu' => 1,
                'perubahan_iph' => 2.31,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.9629,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.4685,
                ],
                [
                    'nama' => 'DAGING SAPI',
                    'andil' => 0.3859,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 3,
                'minggu' => 1,
                'perubahan_iph' => 1.17,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.9196,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.1786,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.0976,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 3,
                'minggu' => 1,
                'perubahan_iph' => 0.32,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'DAGING SAPI',
                    'andil' => 0.4814,
                ],
                [
                    'nama' => 'TAHU MENTAH',
                    'andil' => 0.3714,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.2302,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 3,
                'minggu' => 1,
                'perubahan_iph' => 0.14,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.0793,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.059,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.0128,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 3,
                'minggu' => 2,
                'perubahan_iph' => 1.99,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.7366,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.4685,
                ],
                [
                    'nama' => 'DAGING SAPI',
                    'andil' => 0.3696,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 3,
                'minggu' => 2,
                'perubahan_iph' => 1.05,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.7659,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.3232,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.1012,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 3,
                'minggu' => 2,
                'perubahan_iph' => 0.66,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'DAGING SAPI',
                    'andil' => 0.4814,
                ],
                [
                    'nama' => 'TAHU MENTAH',
                    'andil' => 0.3714,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.3418,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 3,
                'minggu' => 2,
                'perubahan_iph' => 0.65,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.2149,
                ],
                [
                    'nama' => 'DAGING SAPI',
                    'andil' => 0.1261,
                ],
                [
                    'nama' => 'TEMPE',
                    'andil' => 0.1241,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 4,
                'minggu' => 1,
                'perubahan_iph' => -1.21,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.9259,
                ],
                [
                    'nama' => 'MINYAK GORENG',
                    'andil' => -0.486,
                ],
                [
                    'nama' => 'BERAS',
                    'andil' => -0.3239,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 4,
                'minggu' => 1,
                'perubahan_iph' => -1.24,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.7732,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.6852,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => -0.1833,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 4,
                'minggu' => 1,
                'perubahan_iph' => -1.4,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.0993,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.2826,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => -0.2044,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 4,
                'minggu' => 1,
                'perubahan_iph' => -2.86,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.7665,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.5695,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => -0.133,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 4,
                'minggu' => 2,
                'perubahan_iph' => -1.94,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.2534,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.4533,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => -0.3374,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 4,
                'minggu' => 2,
                'perubahan_iph' => -1.96,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -1.0792,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.9735,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => -0.3111,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 4,
                'minggu' => 2,
                'perubahan_iph' => -1.97,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.9023,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.7467,
                ],
                [
                    'nama' => 'MINYAK GORENG',
                    'andil' => -0.4526,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 4,
                'minggu' => 2,
                'perubahan_iph' => -3.06,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.5793,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.9134,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => -0.2755,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 4,
                'minggu' => 3,
                'perubahan_iph' => -2.31,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.4832,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.5339,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => -0.4113,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 4,
                'minggu' => 3,
                'perubahan_iph' => -2.33,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.1972,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -1.1388,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => -0.339,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 4,
                'minggu' => 3,
                'perubahan_iph' => -2.34,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.1337,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.892,
                ],
                [
                    'nama' => 'MINYAK GORENG',
                    'andil' => -0.4011,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 4,
                'minggu' => 3,
                'perubahan_iph' => -2.94,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.5218,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -1.0585,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => -0.3086,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 4,
                'minggu' => 4,
                'perubahan_iph' => -2.03,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.379,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -1.191,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => -0.3674,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 4,
                'minggu' => 4,
                'perubahan_iph' => -2.63,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.4579,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -1.0276,
                ],
                [
                    'nama' => 'MINYAK GORENG',
                    'andil' => -0.2957,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 4,
                'minggu' => 4,
                'perubahan_iph' => -2.68,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.8021,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.5839,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => -0.4529,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 4,
                'minggu' => 4,
                'perubahan_iph' => -3.12,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.6568,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -1.1681,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => -0.3397,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 4,
                'minggu' => 5,
                'perubahan_iph' => -1.9,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.5481,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -1.2206,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => -0.401,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 4,
                'minggu' => 5,
                'perubahan_iph' => -2.88,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.6899,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -1.104,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.2336,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 4,
                'minggu' => 5,
                'perubahan_iph' => -2.9,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -2.0178,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.6201,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => -0.4871,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 4,
                'minggu' => 5,
                'perubahan_iph' => -3.27,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.7981,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -1.2238,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => -0.3548,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 5,
                'minggu' => 1,
                'perubahan_iph' => 3.11,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'BERAS',
                    'andil' => 1.211,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.8742,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.6606,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 5,
                'minggu' => 1,
                'perubahan_iph' => 1.17,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.971,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.4279,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.2246,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 5,
                'minggu' => 1,
                'perubahan_iph' => 0.55,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.3485,
                ],
                [
                    'nama' => 'MINYAK GORENG',
                    'andil' => 0.2936,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.1659,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 5,
                'minggu' => 1,
                'perubahan_iph' => 0.48,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.4346,
                ],
                [
                    'nama' => 'MINYAK GORENG',
                    'andil' => 0.4017,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.1429,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 5,
                'minggu' => 2,
                'perubahan_iph' => 3.34,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'BERAS',
                    'andil' => 1.1815,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.8421,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.8285,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 5,
                'minggu' => 2,
                'perubahan_iph' => 1.66,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 1.2472,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.6252,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.2225,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 5,
                'minggu' => 2,
                'perubahan_iph' => 1.33,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.6586,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.4861,
                ],
                [
                    'nama' => 'MINYAK GORENG',
                    'andil' => 0.4017,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 5,
                'minggu' => 2,
                'perubahan_iph' => 0.74,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.4127,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.374,
                ],
                [
                    'nama' => 'MINYAK GORENG',
                    'andil' => 0.3009,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 5,
                'minggu' => 3,
                'perubahan_iph' => 3.39,
                'status' => '3_STABIL',
                'commodities' => [
                [
                    'nama' => 'BERAS',
                    'andil' => 1.1373,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 1.0554,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.8713,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 5,
                'minggu' => 3,
                'perubahan_iph' => 1.64,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 1.3327,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.6907,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.2169,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 5,
                'minggu' => 3,
                'perubahan_iph' => 1.62,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.8154,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.7388,
                ],
                [
                    'nama' => 'MINYAK GORENG',
                    'andil' => 0.4017,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 5,
                'minggu' => 3,
                'perubahan_iph' => 0.87,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.6318,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.4018,
                ],
                [
                    'nama' => 'MINYAK GORENG',
                    'andil' => 0.3056,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 6,
                'minggu' => 2,
                'perubahan_iph' => 2.21,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.9955,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.5924,
                ],
                [
                    'nama' => 'DAGING SAPI',
                    'andil' => 0.5846,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 6,
                'minggu' => 2,
                'perubahan_iph' => 0.59,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'DAGING SAPI',
                    'andil' => 0.2585,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.2457,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.2181,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 6,
                'minggu' => 2,
                'perubahan_iph' => -0.21,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.8704,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.1369,
                ],
                [
                    'nama' => 'MINYAK GORENG',
                    'andil' => -0.1178,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 6,
                'minggu' => 2,
                'perubahan_iph' => -2.7,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'BERAS',
                    'andil' => -1.3597,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.5819,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.5353,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 6,
                'minggu' => 3,
                'perubahan_iph' => 0.66,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'DAGING SAPI',
                    'andil' => 0.4024,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.389,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.3844,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 6,
                'minggu' => 3,
                'perubahan_iph' => 0.49,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'DAGING SAPI',
                    'andil' => 0.323,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.274,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.2071,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 6,
                'minggu' => 3,
                'perubahan_iph' => -0.53,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.8784,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.1866,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.1167,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 6,
                'minggu' => 3,
                'perubahan_iph' => -2.9,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'BERAS',
                    'andil' => -1.3846,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.6342,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.6193,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 6,
                'minggu' => 4,
                'perubahan_iph' => 0.11,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'DAGING SAPI',
                    'andil' => 0.3635,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => 0.2206,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => 0.1001,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 6,
                'minggu' => 4,
                'perubahan_iph' => -0.94,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.6485,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.4785,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.1662,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 6,
                'minggu' => 4,
                'perubahan_iph' => -1.39,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.3046,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.4102,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.2218,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 6,
                'minggu' => 4,
                'perubahan_iph' => -3.29,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'BERAS',
                    'andil' => -1.4001,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.8237,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.6269,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 7,
                'minggu' => 1,
                'perubahan_iph' => -1.23,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.7074,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.6211,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.1725,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 7,
                'minggu' => 1,
                'perubahan_iph' => -2.17,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.3247,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.6278,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.5598,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 7,
                'minggu' => 1,
                'perubahan_iph' => -2.95,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.4264,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.8153,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.586,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 7,
                'minggu' => 1,
                'perubahan_iph' => -4.98,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -2.102,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.8245,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => -0.6487,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 7,
                'minggu' => 2,
                'perubahan_iph' => -1.32,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.7367,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.6288,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => -0.1905,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 7,
                'minggu' => 2,
                'perubahan_iph' => -2.52,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.3434,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.7369,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.6047,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 7,
                'minggu' => 2,
                'perubahan_iph' => -3.12,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.4414,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.8285,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.7044,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 7,
                'minggu' => 2,
                'perubahan_iph' => -4.49,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.7097,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.7628,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.6117,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 7,
                'minggu' => 3,
                'perubahan_iph' => -1.35,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.7463,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.6313,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => -0.2064,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 7,
                'minggu' => 3,
                'perubahan_iph' => -2.55,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.3803,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.6489,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.5817,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 7,
                'minggu' => 3,
                'perubahan_iph' => -2.65,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.4463,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.8115,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.7486,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 7,
                'minggu' => 3,
                'perubahan_iph' => -3.72,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.7013,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.6117,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.5131,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 7,
                'minggu' => 4,
                'perubahan_iph' => -1.34,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.7673,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.6326,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => -0.2003,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 7,
                'minggu' => 4,
                'perubahan_iph' => -2.17,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.4572,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.7942,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.7773,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 7,
                'minggu' => 4,
                'perubahan_iph' => -2.54,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.4558,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.6819,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => -0.4413,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 7,
                'minggu' => 4,
                'perubahan_iph' => -3.2,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.8061,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.6117,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.5049,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 7,
                'minggu' => 5,
                'perubahan_iph' => -1.3,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.8148,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.6334,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.2369,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 7,
                'minggu' => 5,
                'perubahan_iph' => -1.88,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.4255,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.8102,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.7838,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 7,
                'minggu' => 5,
                'perubahan_iph' => -2.5,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.4967,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.6938,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.3528,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 7,
                'minggu' => 5,
                'perubahan_iph' => -2.93,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -1.8052,
                ],
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.6411,
                ],
                [
                    'nama' => 'CABAI MERAH',
                    'andil' => -0.6279,
                ],
                ],
            ],
            [
                'region' => '3515',
                'tahun' => 2026,
                'bulan' => 8,
                'minggu' => 1,
                'perubahan_iph' => 2.45,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'DAGING SAPI',
                    'andil' => 1.0188,
                ],
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 0.886,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.64,
                ],
                ],
            ],
            [
                'region' => '3516',
                'tahun' => 2026,
                'bulan' => 8,
                'minggu' => 1,
                'perubahan_iph' => 1.18,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'DAGING SAPI',
                    'andil' => 0.5362,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.4097,
                ],
                [
                    'nama' => 'BERAS',
                    'andil' => 0.3863,
                ],
                ],
            ],
            [
                'region' => '3576',
                'tahun' => 2026,
                'bulan' => 8,
                'minggu' => 1,
                'perubahan_iph' => 0.88,
                'status' => '1_NAIK',
                'commodities' => [
                [
                    'nama' => 'DAGING AYAM RAS',
                    'andil' => 1.0896,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => 0.3516,
                ],
                [
                    'nama' => 'TELUR AYAM RAS',
                    'andil' => 0.1918,
                ],
                ],
            ],
            [
                'region' => '3517',
                'tahun' => 2026,
                'bulan' => 8,
                'minggu' => 1,
                'perubahan_iph' => -0.26,
                'status' => '2_TURUN',
                'commodities' => [
                [
                    'nama' => 'BAWANG MERAH',
                    'andil' => -0.4793,
                ],
                [
                    'nama' => 'CABAI RAWIT',
                    'andil' => -0.2438,
                ],
                [
                    'nama' => 'BAWANG PUTIH',
                    'andil' => -0.186,
                ],
                ],
            ],
            ];

            $created = 0;
            $updated = 0;
            $commodityTotal = 0;

            foreach ($data as $item) {
                $regionId = $regions->get($item['region']);
                if (!$regionId) {
                    throw new \RuntimeException("Region {$item['region']} belum tersedia. Jalankan RegionSeeder terlebih dahulu.");
                }

                $iph = IphIndex::query()->updateOrCreate(
                    [
                        'region_id' => $regionId,
                        'tahun' => $item['tahun'],
                        'bulan' => $item['bulan'],
                        'minggu' => $item['minggu'],
                    ],
                    [
                        'perubahan_iph' => $item['perubahan_iph'],
                        'status' => $item['status'],
                        'keterangan' => null,
                    ]
                );

                $iph->commodities()->delete();

                foreach ($item['commodities'] as $index => $commodity) {
                    $variantId = Variant::query()
                        ->whereRaw('LOWER(nama) = ?', [mb_strtolower($commodity['nama'])])
                        ->value('id');

                    $iph->commodities()->create([
                        'nama_komoditas' => $commodity['nama'],
                        'andil' => $commodity['andil'],
                        'urutan' => $index + 1,
                        'variant_id' => $variantId,
                    ]);
                    $commodityTotal++;
                }

                $iph->wasRecentlyCreated ? $created++ : $updated++;
            }

            $this->command?->info('IPH records processed: '.count($data));
            $this->command?->info("IPH records created: {$created}");
            $this->command?->info("IPH records updated: {$updated}");
            $this->command?->info("IPH commodity records created: {$commodityTotal}");
        });
    }
}
