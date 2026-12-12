<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StockSaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_stock_out_decreases_stock_and_creates_a_sale(): void
    {
        $centralConnection = config('database.default');
        $databasePath = database_path('tenant_stock_sale_'.getmypid().'.sqlite');

        if (file_exists($databasePath)) {
            unlink($databasePath);
        }

        try {
            [$admin, $product] = $this->createTenantProduct($databasePath);

            $response = $this->withSession(['tenant_id' => $admin->tenant_id])
                ->actingAs($admin)
                ->post(route('stok.out'), [
                    'product_id' => $product->id,
                    'jumlah' => 3,
                    'keterangan' => 'Penjualan tunai',
                ]);

            $response->assertRedirect();
            $response->assertSessionHas('success', 'Penjualan tercatat dan stok berhasil dikurangi.');

            $this->assertDatabaseHas('products', [
                'id' => $product->id,
                'stok' => 7,
            ], 'tenant');
            $this->assertDatabaseHas('stock_movements', [
                'product_id' => $product->id,
                'tipe' => 'keluar',
                'jumlah' => 3,
                'keterangan' => 'Penjualan tunai',
                'user_id' => $admin->id,
            ], 'tenant');
            $this->assertDatabaseHas('sales', [
                'user_id' => $admin->id,
                'total' => 75000,
            ], 'tenant');
            $this->assertDatabaseHas('sale_items', [
                'product_id' => $product->id,
                'qty' => 3,
                'harga' => 25000,
            ], 'tenant');
        } finally {
            Config::set('database.default', $centralConnection);
            DB::purge('tenant');

            if (file_exists($databasePath)) {
                unlink($databasePath);
            }
        }
    }

    public function test_stock_out_does_not_create_a_sale_when_stock_is_insufficient(): void
    {
        $centralConnection = config('database.default');
        $databasePath = database_path('tenant_stock_sale_insufficient_'.getmypid().'.sqlite');

        if (file_exists($databasePath)) {
            unlink($databasePath);
        }

        try {
            [$admin, $product] = $this->createTenantProduct($databasePath);

            $response = $this->withSession(['tenant_id' => $admin->tenant_id])
                ->actingAs($admin)
                ->post(route('stok.out'), [
                    'product_id' => $product->id,
                    'jumlah' => 11,
                ]);

            $response->assertRedirect();
            $response->assertSessionHas('error');
            $this->assertDatabaseCount('sales', 0, 'tenant');
            $this->assertDatabaseCount('sale_items', 0, 'tenant');
            $this->assertDatabaseCount('stock_movements', 0, 'tenant');
        } finally {
            Config::set('database.default', $centralConnection);
            DB::purge('tenant');

            if (file_exists($databasePath)) {
                unlink($databasePath);
            }
        }
    }

    private function createTenantProduct(string $databasePath): array
    {
        $centralConnection = config('database.default');
        $email = 'stock-sale-'.getmypid().'@example.test';

        $tenant = Tenant::create([
            'nama_perusahaan' => 'Stock Sale Test Store',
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
            'kode' => 'PRD-STOCK-SALE',
            'nama' => 'Produk Sale',
            'kategori' => 'Testing',
            'stok' => 10,
            'harga' => 25000,
        ]);

        Config::set('database.default', $centralConnection);
        DB::purge('tenant');

        return [$admin, $product];
    }
}
