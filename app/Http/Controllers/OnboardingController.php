<?php
namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class OnboardingController extends Controller
{
    public function create() { return view('onboarding'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_perusahaan' => ['required','string','max:150'],
            'nama_pemilik'    => ['required','string','max:100'],
            'email'           => ['required','email','unique:tenants,email'],
            'jumlah_karyawan' => ['required','integer','min:1','max:100000'],
            'jenis_barang_str' => ['required','string','max:500'],
            'db_driver'       => ['required', Rule::in(['sqlite','mysql','pgsql'])],
            'db_host'         => ['required_unless:db_driver,sqlite','nullable','string'],
            'db_port'         => ['nullable','integer'],
            'db_database'     => ['required_unless:db_driver,sqlite','nullable','string'],
            'db_username'     => ['nullable','required_with:db_host','string'],
            'db_password'     => ['nullable','string'],
            'password'        => ['required','min:8','confirmed'],
        ]);

        $data['jenis_barang'] = array_filter(array_map('trim', explode(',', $data['jenis_barang_str'])));

        $dbPath = database_path('tenant_'.preg_replace('/\W+/', '_', strtolower($data['nama_perusahaan'])).'.sqlite');

        $tenant = Tenant::create([
            'nama_perusahaan' => $data['nama_perusahaan'],
            'nama_pemilik'    => $data['nama_pemilik'],
            'email'           => $data['email'],
            'jumlah_karyawan' => $data['jumlah_karyawan'],
            'jenis_barang'    => $data['jenis_barang'],
            'db_driver'       => $data['db_driver'],
            'db_host'         => $data['db_host'] ?? null,
            'db_port'         => $data['db_port'] ?? null,
            'db_database'     => $data['db_driver'] === 'sqlite' ? $dbPath : $data['db_database'],
            'db_username'     => $data['db_username'] ?? null,
            'db_password'     => $data['db_password'] ?? null,
        ]);

        // Buat tabel di database tenant + akun admin pertama
        $tenant->useConnection();
        $tenant->runMigrations();
        DB::connection('tenant')->table('users')->insert([
            'name' => $data['nama_pemilik'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'admin',
            'status' => 'aktif',
            'tenant_id' => $tenant->id,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        return redirect()->route('login')->with('success', 'Pendaftaran berhasil! Silakan login.');
    }
}
