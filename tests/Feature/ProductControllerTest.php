<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Testing\File;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_explains_oms_and_links_to_login(): void
    {
        $this->get(route('landing'))
            ->assertOk()
            ->assertSee('Open Stock Management System')
            ->assertSee(route('login'))
            ->assertSee(route('onboarding.create'));
    }

    public function test_admin_can_import_products_from_csv(): void
    {
        $centralConnection = config('database.default');
        $databasePath = database_path('tenant_product_import_'.getmypid().'.sqlite');

        if (file_exists($databasePath)) {
            unlink($databasePath);
        }

        try {
            $admin = $this->createTenantAdmin($databasePath);
            $file = File::createWithContent(
                'products.csv',
                "kode,nama,kategori,stok,harga\nPRD-101,Kopi,Minuman,12,25000\n",
            )->mimeType('text/csv');

            $response = $this->withSession(['tenant_id' => $admin->tenant_id])
                ->actingAs($admin)
                ->post(route('produk.import'), ['file' => $file]);

            $response->assertRedirect(route('produk.index'));
            $this->assertDatabaseHas('products', [
                'kode' => 'PRD-101',
                'nama' => 'Kopi',
                'kategori' => 'Minuman',
                'stok' => 12,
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

    public function test_invalid_product_row_is_reported_without_importing_it(): void
    {
        $centralConnection = config('database.default');
        $databasePath = database_path('tenant_product_import_invalid_'.getmypid().'.sqlite');

        if (file_exists($databasePath)) {
            unlink($databasePath);
        }

        try {
            $admin = $this->createTenantAdmin($databasePath);
            $file = File::createWithContent(
                'products.csv',
                "kode,nama,kategori,stok,harga\n,Teh,Minuman,12,15000\n",
            )->mimeType('text/csv');

            $response = $this->from(route('produk.index'))
                ->withSession(['tenant_id' => $admin->tenant_id])
                ->actingAs($admin)
                ->post(route('produk.import'), ['file' => $file]);

            $response->assertRedirectBackWithErrors('file');
            $this->assertDatabaseMissing('products', ['nama' => 'Teh'], 'tenant');
        } finally {
            Config::set('database.default', $centralConnection);
            DB::purge('tenant');

            if (file_exists($databasePath)) {
                unlink($databasePath);
            }
        }
    }

    private function createTenantAdmin(string $databasePath): User
    {
        $centralConnection = config('database.default');
        $email = 'product-admin-'.getmypid().'@example.test';

        $tenant = Tenant::create([
            'nama_perusahaan' => 'Product Import Test Store',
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

        Config::set('database.default', $centralConnection);
        DB::purge('tenant');

        return $admin;
    }
}
