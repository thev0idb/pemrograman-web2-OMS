<?php
namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

// Kolom CSV/XLSX wajib: name, email, password (opsional)
class EmployeesImport implements ToModel, WithHeadingRow, WithValidation
{
    public function __construct(private ?int $tenantId) {}

    public function model(array $row)
    {
        return new User([
            'name'      => $row['name'],
            'email'     => $row['email'],
            'password'  => Hash::make($row['password'] ?? 'karyawan123'),
            'role'      => 'karyawan',
            'status'    => 'aktif',
            'tenant_id' => $this->tenantId,
        ]);
    }

    public function rules(): array
    {
        return [
            'name'  => ['required','string','max:100'],
            'email' => ['required','email','unique:users,email'],
        ];
    }
}
