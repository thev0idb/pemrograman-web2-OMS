<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class OnboardingRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_sqlite_registration_creates_a_tenant_and_admin_account(): void
    {
        $processId = getmypid();
        $companyName = 'Tenant Registration Test '.$processId;
        $email = 'tenant-registration-'.$processId.'@example.test';
        $databasePath = database_path('tenant_tenant_registration_test_'.$processId.'.sqlite');
        $defaultConnection = config('database.default');

        try {
            $response = $this->post(route('onboarding.store'), [
                'nama_perusahaan' => $companyName,
                'nama_pemilik' => 'Test Owner',
                'email' => $email,
                'jumlah_karyawan' => 1,
                'jenis_barang_str' => 'Testing',
                'db_driver' => 'sqlite',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ]);

            $response->assertRedirect(route('login'));
            $this->assertDatabaseHas('tenants', ['email' => $email], 'sqlite');
            $this->assertDatabaseHas('users', [
                'email' => $email,
                'role' => 'admin',
                'status' => 'aktif',
            ], 'tenant');
        } finally {
            DB::purge('tenant');
            Config::set('database.default', $defaultConnection);

            if (file_exists($databasePath)) {
                unlink($databasePath);
            }
        }
    }
}
