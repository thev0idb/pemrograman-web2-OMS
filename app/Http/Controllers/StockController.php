<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function in(Request $request)
    {
        $data = $request->validate([
            'product_id'  => ['required','exists:products,id'],
            'jumlah'      => ['required','integer','min:1'],
            'keterangan'  => ['nullable','string','max:255'],
        ]);

        DB::transaction(function () use ($data) {
            $p = Product::lockForUpdate()->findOrFail($data['product_id']);
            $p->increment('stok', $data['jumlah']);
            StockMovement::create($data + ['tipe' => 'masuk', 'user_id' => auth()->id()]);
        });

        return back()->with('success', 'Stok masuk dicatat.');
    }

    public function out(Request $request)
    {
        $data = $request->validate([
            'product_id'  => ['required','exists:products,id'],
            'jumlah'      => ['required','integer','min:1'],
            'keterangan'  => ['nullable','string','max:255'],
        ]);

        DB::transaction(function () use ($data, $request) {
            $p = Product::lockForUpdate()->findOrFail($data['product_id']);
            if ($p->stok < $data['jumlah']) {
                $request->session()->flash('error', "Stok {$p->nama} tidak cukup (sisa {$p->stok}).");
                return;
            }
            $p->decrement('stok', $data['jumlah']);
            StockMovement::create($data + ['tipe' => 'keluar', 'user_id' => auth()->id()]);
            $request->session()->flash('success', 'Stok keluar dicatat.');
        });

        return back();
    }
}
