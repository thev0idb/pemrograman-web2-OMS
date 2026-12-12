<?php

namespace Tests\Feature;

use App\Exports\SalesExport;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class SaleExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_tenant_can_export_filtered_sales_to_excel(): void
    {
        $centralConnection = config('database.default');
        $databasePath = database_path('tenant_sale_excel_export_'.getmypid().'.sqlite');

        if (file_exists($databasePath)) {
            unlink($databasePath);
        }

        try {
            $admin = $this->createTenantSaleData($databasePath);
            Excel::fake();

            $response = $this->withSession(['tenant_id' => $admin->tenant_id])
                ->actingAs($admin)
                ->get(route('penjualan.excel', [
                    'dari' => '2026-01-01',
                    'sampai' => '2026-01-31',
                ]));

            $response->assertOk();
            Excel::assertDownloaded(
                'penjualan_2026-01-01_2026-01-31.xlsx',
                fn (SalesExport $export): bool => $export->collection()->pluck('nomor')->all() === ['INV-001'],
            );
        } finally {
            Config::set('database.default', $centralConnection);
            DB::purge('tenant');

            if (file_exists($databasePath)) {
                unlink($databasePath);
            }
        }
    }

    public function test_authenticated_tenant_can_export_filtered_sales_to_pdf(): void
    {
        $centralConnection = config('database.default');
        $databasePath = database_path('tenant_sale_pdf_export_'.getmypid().'.sqlite');

        if (file_exists($databasePath)) {
            unlink($databasePath);
        }

        try {
            $admin = $this->createTenantSaleData($databasePath);

            $response = $this->withSession(['tenant_id' => $admin->tenant_id])
                ->actingAs($admin)
                ->get(route('penjualan.pdf', [
                    'dari' => '2026-02-01',
                    'sampai' => '2026-02-28',
                ]));

            $response->assertDownload('penjualan_2026-02-01_2026-02-28.pdf');
        } finally {
            Config::set('database.default', $centralConnection);
            DB::purge('tenant');

            if (file_exists($databasePath)) {
                unlink($databasePath);
            }
        }
    }

    private function createTenantSaleData(string $databasePath): User
    {
        $centralConnection = config('database.default');
        $email = 'sale-admin-'.getmypid().'@example.test';

        $tenant = Tenant::create([
            'nama_perusahaan' => 'Sale Export Test Store',
            'nama_pemilik' => 'Test Admin',
            'email' => $email,
            'jumlah_karyawan' => 1,
            'jenis_barang' => ['Testing'],
            'db_driver' => 'sqlite',
            'db_database' => $databasePath,
        ]);

        $tenant->useConnection();
        $tenant->runMigrations();

        $admin = User::create([
            'name' => 'Test Admin',
            'email' => $email,
            'password' => Hash::make('admin-secret'),
            'role' => 'admin',
            'status' => 'aktif',
            'tenant_id' => $tenant->id,
        ]);

        $product = Product::create([
            'kode' => 'PRD-EXPORT',
            'nama' => 'Produk Export',
            'kategori' => 'Testing',
            'stok' => 100,
            'harga' => 25000,
        ]);

        $janSale = Sale::create([
            'nomor' => 'INV-001',
            'user_id' => $admin->id,
            'total' => 50000,
            'tanggal' => '2026-01-15 10:00:00',
        ]);
        SaleItem::create([
            'sale_id' => $janSale->id,
            'product_id' => $product->id,
            'qty' => 2,
            'harga' => 25000,
        ]);

        $febSale = Sale::create([
            'nomor' => 'INV-002',
            'user_id' => $admin->id,
            'total' => 25000,
            'tanggal' => '2026-02-15 10:00:00',
        ]);
        SaleItem::create([
            'sale_id' => $febSale->id,
            'product_id' => $product->id,
            'qty' => 1,
            'harga' => 25000,
        ]);

        Config::set('database.default', $centralConnection);
        DB::purge('tenant');

        return $admin;
    }
}
