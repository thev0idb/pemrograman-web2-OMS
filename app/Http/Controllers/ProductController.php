<?php
namespace App\Http\Controllers;

use App\Imports\ProductsImport;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException as ExcelValidationException;

class ProductController extends Controller
{
    public function index()
    {
        return view('produk.index', ['products' => Product::orderBy('nama')->paginate(20)]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode'    => ['required','string','max:50','unique:products,kode'],
            'nama'    => ['required','string','max:150'],
            'kategori'=> ['required','string','max:100'],
            'harga'   => ['required','integer','min:0'],
            'stok'    => ['required','integer','min:0'],
        ]);
        Product::create($data);
        return back()->with('success', 'Produk ditambahkan.');
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required','file','mimes:csv,xlsx','max:5120'],
        ], ['file.mimes' => 'File harus berformat CSV atau XLSX.']);

        try {
            Excel::import(new ProductsImport, $request->file('file'));
        } catch (ExcelValidationException $exception) {
            $messages = collect($exception->failures())
                ->flatMap(fn ($failure) => $failure->toArray())
                ->implode(' ');

            return back()->withErrors(['file' => $messages]);
        }

        return redirect()->route('produk.index')->with('success', 'Data produk berhasil diimport.');
    }

    public function update(Request $request, Product $produk)
    {
        $data = $request->validate([
            'kode'    => ['required','string','max:50','unique:products,kode,'.$produk->id],
            'nama'    => ['required','string','max:150'],
            'kategori'=> ['required','string','max:100'],
            'harga'   => ['required','integer','min:0'],
        ]);
        $produk->update($data);
        return back()->with('success', 'Produk diperbarui.');
    }

    public function destroy(Product $produk)
    {
        $produk->delete();
        return back()->with('success', 'Produk dihapus.');
    }
}
