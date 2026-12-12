<?php

namespace Tests\Feature;

use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_registered_owner_can_log_in_and_use_tenant_dashboard(): void
    {
        $centralConnection = config('database.default');
        $sessionDriver = config('session.driver');
        $sessionConnection = config('session.connection');
        $email = 'owner-login@example.test';
        $password = 'secret-password';
        $databasePath = database_path('tenant_auth_success_'.getmypid().'.sqlite');

        if (file_exists($databasePath)) {
            unlink($databasePath);
        }

        try {
            config([
                'session.driver' => 'database',
                'session.connection' => $centralConnection,
            ]);

            $this->createTenantWithAdmin($email, $password, $databasePath, $centralConnection);
            $tenantId = Tenant::query()->where('email', $email)->value('id');

            $loginResponse = $this->post(route('login'), [
                'email' => $email,
                'password' => $password,
            ]);
            $loginResponse->assertRedirect(route('dashboard'));
            $loginResponse->assertSessionHasAll([
                'tenant_id' => $tenantId,
                Auth::guard('web')->getName() => 1,
            ]);

            Config::set('database.default', $centralConnection);
            DB::purge('tenant');

            $this->get(route('dashboard'))->assertOk();

            Config::set('database.default', $centralConnection);
            DB::purge('tenant');

            $this->get(route('login'))->assertRedirect(route('dashboard'));

            Config::set('database.default', $centralConnection);
            DB::purge('tenant');

            $this->get(route('dashboard'))->assertOk();
        } finally {
            Config::set('database.default', $centralConnection);
            Config::set('session.driver', $sessionDriver);
            Config::set('session.connection', $sessionConnection);
            DB::purge('tenant');

            if (file_exists($databasePath)) {
                unlink($databasePath);
            }
        }
    }

    public function test_login_rejects_an_incorrect_tenant_password(): void
    {
        $centralConnection = config('database.default');
        $sessionDriver = config('session.driver');
        $sessionConnection = config('session.connection');
        $email = 'owner-invalid-password@example.test';
        $databasePath = database_path('tenant_auth_failure_'.getmypid().'.sqlite');

        if (file_exists($databasePath)) {
            unlink($databasePath);
        }

        try {
            config([
                'session.driver' => 'database',
                'session.connection' => $centralConnection,
            ]);

            $this->createTenantWithAdmin($email, 'secret-password', $databasePath, $centralConnection);

            $this->from(route('login'))
                ->post(route('login'), [
                    'email' => $email,
                    'password' => 'wrong-password',
                ])
                ->assertRedirectBackWithErrors(['email']);
        } finally {
            Config::set('database.default', $centralConnection);
            Config::set('session.driver', $sessionDriver);
            Config::set('session.connection', $sessionConnection);
            DB::purge('tenant');

            if (file_exists($databasePath)) {
                unlink($databasePath);
            }
        }
    }

    private function createTenantWithAdmin(
        string $email,
        string $password,
        string $databasePath,
        string $centralConnection,
    ): void {
        $tenant = Tenant::create([
            'nama_perusahaan' => 'Login Test Store',
            'nama_pemilik' => 'Test Owner',
            'email' => $email,
            'jumlah_karyawan' => 1,
            'jenis_barang' => ['Testing'],
            'db_driver' => 'sqlite',
            'db_database' => $databasePath,
        ]);

        $tenant->useConnection();
        $tenant->runMigrations();

        DB::connection('tenant')->table('users')->insert([
            'name' => 'Test Owner',
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
            'status' => 'aktif',
            'tenant_id' => $tenant->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Config::set('database.default', $centralConnection);
        DB::purge('tenant');
    }
}
