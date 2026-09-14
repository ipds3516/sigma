<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class InitBulogCommodities extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bulog:init';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Inisialisasi data master HET Bulog';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $data = [
            ['alias_name' => 'Beras Premium', 'variant_id' => 7, 'het' => 14900, 'key_name' => 'premium'],
            ['alias_name' => 'Beras Medium', 'variant_id' => 6, 'het' => 12500, 'key_name' => 'medium'],
            ['alias_name' => 'Beras SPHP Bulog', 'variant_id' => 8, 'het' => 12500, 'key_name' => 'sphp'],
            ['alias_name' => 'Minyakita', 'variant_id' => 47, 'het' => 15700, 'key_name' => 'minyakita']
        ];
        
        foreach ($data as $item) {
            \App\Models\BulogCommodity::firstOrCreate(
                ['key_name' => $item['key_name']],
                $item
            );
        }
        
        $this->info('Data master Bulog berhasil diinisialisasi.');
    }
}
