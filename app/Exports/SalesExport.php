<?php
namespace App\Exports;

use App\Models\Sale;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SalesExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private $sales) {}

    public function collection() { return $this->sales; }

    public function headings(): array
    {
        return ['Nomor','Tanggal','Kasir','Total','Item'];
    }

    public function map($sale): array
    {
        return [
            $sale->nomor,
            $sale->tanggal->format('d-m-Y H:i'),
            $sale->kasir?->name ?? '-',
            $sale->total,
            $sale->items->map(fn ($i) => $i->product->nama.' x'.$i->qty)->implode(', '),
        ];
    }
}
