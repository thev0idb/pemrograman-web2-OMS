<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $label = [];
        $nilai = [];
        for ($i = 29; $i >= 0; $i--) {
            $tgl = now()->subDays($i)->toDateString();
            $label[] = $tgl;
            $nilai[] = Sale::whereDate('tanggal', $tgl)->sum('total');
        }

        $terlaris = DB::table('sale_items')
            ->join('products', 'products.id', '=', 'sale_items.product_id')
            ->selectRaw('products.nama, SUM(sale_items.qty) as qty')
            ->groupBy('products.id', 'products.nama')
            ->orderByDesc('qty')->limit(5)->get();

        return view('dashboard', [
            'grafik' => ['label' => $label, 'nilai' => $nilai],
            'terlaris' => $terlaris,
            'totalPenjualan' => Sale::whereMonth('tanggal', now()->month)->sum('total'),
            'stokMenipis' => Product::where('stok', '<', 10)->get(),
        ]);
    }
}
