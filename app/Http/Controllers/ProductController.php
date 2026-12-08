<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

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
