<?php

namespace Database\Seeders;

use App\Models\Variant;
use Illuminate\Database\Seeder;

class VariantIconSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $map = [
            '37' => 'bawang_bombai.svg',
            '13' => 'bawang_merah.svg',
            '38' => 'bawang_putih_honai.svg', // Bawang Putih Honan
            '39' => 'bawang_putih_kating.svg',
            '52' => 'beras_medium.svg',
            '51' => 'beras_premium.svg',
            '1'  => 'beras_SPH_bulog.svg',
            '102'=> 'buncis.svg',
            '9'  => 'cabai_merah_besar.svg',
            '10' => 'cabai_rawit_merah.svg',
            '43' => 'daging_ayam_kampung.svg',
            '27' => 'daging_ayam_ras.svg',
            '19' => 'daging_sapi_paha_belakang.svg',
            '41' => 'garam.svg', // Garam Halus
            '14' => 'gula_pasir_curah.svg',
            '24' => 'ikan_bandeng.svg',
            '30' => 'ikan_kembung.svg',
            '23' => 'ikan_teri.svg',
            '20' => 'ikan_tongkol.svg',
            '34' => 'jagung_lokal_pipilan.svg',
            '46' => 'kacang_hijau.svg',
            '4'  => 'kacang_panjang.svg',
            '45' => 'kacang_tanah.svg',
            '58' => 'kangkung.svg',
            '48' => 'kedelai_impor.svg',
            '28' => 'kedelai_lokal.svg',
            '57' => 'kentang.svg', // Kentang Sedang
            '3'  => 'ketimun_sedang.svg',
            '42' => 'mie_instant.svg',
            '16' => 'minyak_goreng_curah.svg',
            '17' => 'minyak_goreng_premium.svg',
            '18' => 'minyak_kita.svg',
            '54' => 'pisang_lokal.svg',
            '5'  => 'sawi_hijau.svg',
            '31' => 'susu_kental_manis.svg',
            '44' => 'telur_ayam_kampung.svg',
            '25' => 'telus_ayam_ras.svg', // Telur Ayam Ras
            '36' => 'tempe.svg', // Tempe Bungkus
            '26' => 'tepung_terigu.svg',
            '56' => 'tomat.svg',
            '40' => 'udang_basah.svg',
        ];

        $matched = 0;
        $unmatchedFiles = [];
        $unmatchedVariants = [];

        foreach ($map as $sp2kpId => $filename) {
            $path = 'commodity-icons/' . $filename;
            
            $updated = Variant::where('sp2kp_variant_id', $sp2kpId)->update([
                'icon_path' => $path
            ]);

            if ($updated > 0) {
                $matched++;
            } else {
                $unmatchedFiles[] = $filename;
                $unmatchedVariants[] = $sp2kpId;
            }
        }

        $this->command->info("Seeded {$matched} out of " . count($map) . " variants.");

        if (!empty($unmatchedFiles)) {
            $this->command->warn("The following icons could not be matched to an existing variant:");
            foreach ($unmatchedFiles as $idx => $file) {
                $this->command->warn("- $file (SP2KP ID: " . $unmatchedVariants[$idx] . ")");
            }
        }
    }
}
