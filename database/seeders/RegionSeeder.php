<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $regions = [
            [
                'kode_provinsi' => '35',
                'kode_kab_kota' => '3515',
                'nama' => 'Kabupaten Sidoarjo',
                'is_primary' => false,
            ],
            [
                'kode_provinsi' => '35',
                'kode_kab_kota' => '3516',
                'nama' => 'Kabupaten Mojokerto',
                'is_primary' => true,
            ],
            [
                'kode_provinsi' => '35',
                'kode_kab_kota' => '3517',
                'nama' => 'Kabupaten Jombang',
                'is_primary' => false,
            ],
            [
                'kode_provinsi' => '35',
                'kode_kab_kota' => '3576',
                'nama' => 'Kota Mojokerto',
                'is_primary' => false,
            ],
            [
                'kode_provinsi' => '35',
                'kode_kab_kota' => '35',
                'nama' => 'Provinsi Jawa Timur',
                'is_primary' => false,
            ],
        ];

        foreach ($regions as $regionData) {
            Region::updateOrCreate(
                [
                    'kode_provinsi' => $regionData['kode_provinsi'],
                    'kode_kab_kota' => $regionData['kode_kab_kota'],
                ],
                [
                    'nama' => $regionData['nama'],
                    'is_primary' => $regionData['is_primary'],
                ]
            );
        }
    }
}
