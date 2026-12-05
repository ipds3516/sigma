<?php

namespace Tests\Feature;

use App\Models\DailyPrice;
use App\Models\Region;
use App\Models\Variant;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PriceDataControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $region;

    protected $variant;

    protected function setUp(): void
    {
        parent::setUp();

        $this->region = Region::create([
            'kode_provinsi' => '35',
            'kode_kab_kota' => '3516',
            'nama' => 'Kabupaten Mojokerto',
            'is_primary' => true,
        ]);

        $this->variant = Variant::create([
            'sp2kp_variant_id' => '1',
            'nama' => 'Item A',
            'satuan' => 'kg',
            'is_public' => true,
            'is_active' => true,
        ]);
    }

    public function test_data_harga_page_accessible()
    {
        $response = $this->get('/data-harga');
        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page->component('DataHarga'));
    }

    public function test_default_date_range_uses_latest_7_available_dates()
    {
        for ($i = 1; $i <= 20; $i++) {
            DailyPrice::create([
                'variant_id' => $this->variant->id,
                'region_id' => $this->region->id,
                'tanggal' => '2026-08-' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'harga' => $i % 2 !== 0 ? 1000 * $i : null,
            ]);
        }

        $response = $this->get('/data-harga');
        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('DataHarga')
            ->where('startDate', '2026-08-07')
            ->where('endDate', '2026-08-19')
        );
    }

    public function test_filtering_and_pagination_works()
    {
        for ($i = 2; $i <= 25; $i++) {
            Variant::create([
                'sp2kp_variant_id' => (string) $i,
                'nama' => 'Item ' . $i,
                'satuan' => 'kg',
                'is_public' => true,
                'is_active' => true,
            ]);
        }

        DailyPrice::create([
            'variant_id' => $this->variant->id,
            'region_id' => $this->region->id,
            'tanggal' => Carbon::parse('2026-08-01')->format('Y-m-d'),
            'harga' => 10000,
        ]);

        $response = $this->get('/data-harga?start_date=2026-08-01&end_date=2026-08-10');

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('DataHarga')
            ->where('variantsPaginated.total', 25)
            ->where('variantsPaginated.last_page', 2)
        );
    }

    public function test_null_price_display()
    {
        DailyPrice::create([
            'variant_id' => $this->variant->id,
            'region_id' => $this->region->id,
            'tanggal' => '2026-08-01',
            'harga' => null,
        ]);

        $response = $this->get('/data-harga?start_date=2026-08-01&end_date=2026-08-01');
        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('DataHarga')
            ->has('latestDates', 0)
        );
    }

    public function test_csv_export()
    {
        DailyPrice::create([
            'variant_id' => $this->variant->id,
            'region_id' => $this->region->id,
            'tanggal' => '2026-08-01',
            'harga' => 15000,
        ]);

        DailyPrice::create([
            'variant_id' => $this->variant->id,
            'region_id' => $this->region->id,
            'tanggal' => '2026-08-02',
            'harga' => 16500,
        ]);

        $response = $this->get('/data-harga?start_date=2026-08-01&end_date=2026-08-02&export=csv');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $csv = $response->streamedContent();
        $this->assertStringContainsString('No,Komoditas,Satuan,"1 Agt 2026","2 Agt 2026"', $csv);
        $this->assertStringContainsString('1,"Item A",kg,15000,16500', $csv);
    }

    public function test_xlsx_export()
    {
        DailyPrice::create([
            'variant_id' => $this->variant->id,
            'region_id' => $this->region->id,
            'tanggal' => '2026-08-01',
            'harga' => 15000,
        ]);

        DailyPrice::create([
            'variant_id' => $this->variant->id,
            'region_id' => $this->region->id,
            'tanggal' => '2026-08-02',
            'harga' => 16500,
        ]);

        $response = $this->get('/data-harga?start_date=2026-08-01&end_date=2026-08-02&export=xlsx');
        $response->assertStatus(200);
        $response->assertHeader(
            'Content-Type',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        );

        $file = $response->getFile();
        $this->assertFileExists($file->getPathname());

        $reader = new \OpenSpout\Reader\XLSX\Reader();
        $reader->open($file->getPathname());

        $rows = [];
        foreach ($reader->getSheetIterator() as $sheet) {
            foreach ($sheet->getRowIterator() as $row) {
                $rows[] = $row->toArray();
            }
            break;
        }
        $reader->close();

        $this->assertSame(['No', 'Komoditas', 'Satuan', '1 Agt 2026', '2 Agt 2026'], $rows[2]);
        $this->assertSame([1, 'Item A', 'kg', 15000, 16500], $rows[3]);
    }
}
