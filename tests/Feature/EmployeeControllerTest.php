<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EmployeeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_add_an_active_employee_to_their_tenant(): void
    {
        $centralConnection = config('database.default');
        $databasePath = database_path('tenant_employee_create_'.getmypid().'.sqlite');

        if (file_exists($databasePath)) {
            unlink($databasePath);
        }

        try {
            $admin = $this->createTenantAdmin($databasePath);

            $this->withSession(['tenant_id' => $admin->tenant_id])
                ->actingAs($admin)
                ->get(route('karyawan.create'))
                ->assertOk()
                ->assertSee('Tambah Karyawan');
            Config::set('database.default', $centralConnection);
            DB::purge('tenant');

            $response = $this->withSession(['tenant_id' => $admin->tenant_id])
                ->actingAs($admin)
                ->post(route('karyawan.store'), [
                    'name' => 'Karyawan Baru',
                    'email' => 'pegawai@example.test',
                    'password' => 'employee-secret',
                    'password_confirmation' => 'employee-secret',
                    'role' => 'admin',
                    'status' => 'resign',
                    'tenant_id' => 999,
                ]);

            $response->assertRedirect(route('karyawan.index'));
            $this->assertDatabaseHas('users', [
                'name' => 'Karyawan Baru',
                'email' => 'pegawai@example.test',
                'role' => 'karyawan',
                'status' => 'aktif',
                'tenant_id' => $admin->tenant_id,
            ], 'tenant');
            $this->assertTrue(Hash::check(
                'employee-secret',
                DB::connection('tenant')->table('users')->where('email', 'pegawai@example.test')->value('password'),
            ));
        } finally {
            Config::set('database.default', $centralConnection);
            DB::purge('tenant');

            if (file_exists($databasePath)) {
                unlink($databasePath);
            }
        }
    }

    public function test_non_admin_cannot_add_an_employee(): void
    {
        $centralConnection = config('database.default');
        $databasePath = database_path('tenant_employee_forbidden_'.getmypid().'.sqlite');

        if (file_exists($databasePath)) {
            unlink($databasePath);
        }

        try {
            $admin = $this->createTenantAdmin($databasePath);
            Tenant::findOrFail($admin->tenant_id)->useConnection();
            $employee = User::create([
                'name' => 'Existing Employee',
                'email' => 'existing@example.test',
                'password' => Hash::make('employee-secret'),
                'role' => 'karyawan',
                'status' => 'aktif',
                'tenant_id' => $admin->tenant_id,
            ]);
            Config::set('database.default', $centralConnection);
            DB::purge('tenant');

            $this->withSession(['tenant_id' => $admin->tenant_id])
                ->actingAs($employee)
                ->post(route('karyawan.store'), [
                    'name' => 'Unauthorized Employee',
                    'email' => 'unauthorized@example.test',
                    'password' => 'employee-secret',
                    'password_confirmation' => 'employee-secret',
                ])
                ->assertForbidden();

            $this->assertDatabaseMissing('users', ['email' => 'unauthorized@example.test'], 'tenant');
        } finally {
            Config::set('database.default', $centralConnection);
            DB::purge('tenant');

            if (file_exists($databasePath)) {
                unlink($databasePath);
            }
        }
    }

    public function test_duplicate_email_is_rejected_without_creating_an_employee(): void
    {
        $centralConnection = config('database.default');
        $databasePath = database_path('tenant_employee_duplicate_'.getmypid().'.sqlite');

        if (file_exists($databasePath)) {
            unlink($databasePath);
        }

        try {
            $admin = $this->createTenantAdmin($databasePath);

            $this->from(route('karyawan.create'))
                ->withSession(['tenant_id' => $admin->tenant_id])
                ->actingAs($admin)
                ->post(route('karyawan.store'), [
                    'name' => 'Duplicate Employee',
                    'email' => $admin->email,
                    'password' => 'employee-secret',
                    'password_confirmation' => 'employee-secret',
                ])
                ->assertRedirectBackWithErrors([
                    'email' => 'The email has already been taken.',
                ]);

            $this->assertDatabaseCount('users', 1, 'tenant');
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
        $email = 'admin-'.getmypid().'@example.test';

        $tenant = Tenant::create([
            'nama_perusahaan' => 'Employee Test Store',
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
