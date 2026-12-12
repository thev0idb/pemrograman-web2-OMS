<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StockController extends Controller
{
    public function in(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:255'],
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
            'product_id' => ['required', 'exists:products,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($data, $request) {
            $p = Product::lockForUpdate()->findOrFail($data['product_id']);

            if ($p->stok < $data['jumlah']) {
                $request->session()->flash('error', "Stok {$p->nama} tidak cukup (sisa {$p->stok}).");

                return;
            }

            $p->decrement('stok', $data['jumlah']);

            StockMovement::create([
                ...$data,
                'tipe' => 'keluar',
                'keterangan' => $data['keterangan'] ?: 'Penjualan barang',
                'user_id' => auth()->id(),
            ]);

            $sale = Sale::create([
                'nomor' => 'INV-'.now()->format('YmdHis').'-'.Str::upper(Str::random(6)),
                'user_id' => auth()->id(),
                'total' => $p->harga * $data['jumlah'],
                'tanggal' => now(),
            ]);

            SaleItem::create([
                'sale_id' => $sale->id,
                'product_id' => $p->id,
                'qty' => $data['jumlah'],
                'harga' => $p->harga,
            ]);

            $request->session()->flash('success', 'Penjualan tercatat dan stok berhasil dikurangi.');
        });

        return back();
    }
}
