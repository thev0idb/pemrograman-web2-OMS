<?php
namespace App\Http\Controllers;

use App\Imports\EmployeesImport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class EmployeeController extends Controller
{
    public function index()
    {
        return view('karyawan.index', ['karyawans' => User::orderBy('name')->paginate(20)]);
    }

    public function showImport() { return view('karyawan.import'); }

    public function doImport(Request $request)
    {
        $request->validate([
            'file' => ['required','file','mimes:csv,xlsx','max:5120'],
        ], ['file.mimes' => 'File harus berformat CSV atau XLSX.']);

        Excel::import(new EmployeesImport(auth()->user()->tenant_id), $request->file('file'));
        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil diimport.');
    }

    // Hanya admin yang boleh mengubah kredensial & status
    public function updateCredentials(Request $request, User $karyawan)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $data = $request->validate([
            'email'    => ['required','email', Rule::unique('users')->ignore($karyawan->id)],
            'password' => ['nullable','min:8','confirmed'],
        ]);

        $karyawan->email = $data['email'];
        if (!empty($data['password'])) {
            $karyawan->password = Hash::make($data['password']);
        }
        $karyawan->save();

        return back()->with('success', 'Kredensial karyawan diperbarui.');
    }

    public function toggleStatus(Request $request, User $karyawan)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $data = $request->validate(['status' => ['required', Rule::in(['aktif','resign'])]]);
        $karyawan->update($data);

        return back()->with('success', 'Status karyawan menjadi '.$data['status'].'.');
    }
}
