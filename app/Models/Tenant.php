<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class Tenant extends Model
{
    protected $guarded = [];

    protected $casts = ['jenis_barang' => 'array'];

    // Alihkan koneksi default ke database tenant ini secara runtime.
    public function useConnection(): void
    {
        if ($this->db_driver === 'sqlite' && ! file_exists($this->db_database)) {
            touch($this->db_database);
        }

        $connection = [
            'driver' => $this->db_driver,
            'database' => $this->db_database,
            'charset' => $this->db_driver === 'pgsql' ? 'utf8' : 'utf8mb4',
            'prefix' => '',
            'foreign_key_constraints' => true,
        ];

        if ($this->db_driver !== 'sqlite') {
            $connection += [
                'host' => $this->db_host,
                'port' => $this->db_port,
                'username' => $this->db_username,
                'password' => $this->db_password,
            ];
        }

        Config::set('database.connections.tenant', $connection);
        Config::set('database.default', 'tenant');
        DB::purge('tenant');
    }

    public function runMigrations(): void
    {
        Artisan::call('migrate', [
            '--path' => 'database/migrations/tenant',
            '--database' => 'tenant',
            '--force' => true,
        ]);
    }
}
