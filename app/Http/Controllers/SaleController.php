<?php
namespace App\Http\Controllers;

use App\Exports\SalesExport;
use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class SaleController extends Controller
{
    private function filter(Request $request)
    {
        $request->validate([
            'dari'   => ['nullable','date'],
            'sampai' => ['nullable','date','after_or_equal:dari'],
        ]);

        return Sale::with('kasir','items.product')
            ->when($request->dari && $request->sampai,
                fn ($q) => $q->periode($request->dari, $request->sampai))
            ->orderByDesc('tanggal')->paginate(20)->withQueryString();
    }

    public function index(Request $request)
    {
        return view('penjualan.index', [
            'sales'  => $this->filter($request),
            'dari'   => $request->dari,
            'sampai' => $request->sampai,
        ]);
    }

    public function exportExcel(Request $request)
    {
        $sales = Sale::with('kasir','items.product')
            ->when($request->dari && $request->sampai,
                fn ($q) => $q->periode($request->dari, $request->sampai))
            ->orderByDesc('tanggal')->get();

        return Excel::download(new SalesExport($sales),
            'penjualan_'.$request->dari.'_'.$request->sampai.'.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $sales = Sale::with('kasir','items.product')
            ->when($request->dari && $request->sampai,
                fn ($q) => $q->periode($request->dari, $request->sampai))
            ->orderByDesc('tanggal')->get();

        $pdf = Pdf::loadView('penjualan.pdf', [
            'sales' => $sales, 'dari' => $request->dari, 'sampai' => $request->sampai,
        ]);
        return $pdf->download('penjualan_'.$request->dari.'_'.$request->sampai.'.pdf');
    }
}
