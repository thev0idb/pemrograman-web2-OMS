<!DOCTYPE html><html><head><meta charset="utf-8">
<style>body{font-family:Arial;font-size:12px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #999;padding:6px}</style></head>
<body>
<h2>Laporan Penjualan {{ $dari }} s/d {{ $sampai }}</h2>
<table><tr><th>Nomor</th><th>Tanggal</th><th>Kasir</th><th>Item</th><th>Total</th></tr>
@foreach($sales as $s)
<tr><td>{{ $s->nomor }}</td><td>{{ $s->tanggal->format('d-m-Y H:i') }}</td><td>{{ $s->kasir?->name ?? '-' }}</td>
<td>{{ $s->items->map(fn($i) => $i->product->nama.' x'.$i->qty)->implode(', ') }}</td>
<td>Rp {{ number_format($s->total,0,',','.') }}</td></tr>
@endforeach
<tr><td colspan="4" style="text-align:right"><strong>Total</strong></td><td><strong>Rp {{ number_format($sales->sum('total'),0,',','.') }}</strong></td></tr>
</table>
</body></html>
