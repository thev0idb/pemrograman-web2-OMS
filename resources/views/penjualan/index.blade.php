@extends('layouts.app')
@section('content')
<h1>Data Penjualan</h1>
<div class="card">
  <form method="get" style="display:flex;gap:10px;align-items:end">
    <div><label>Dari</label><input type="date" name="dari" value="{{ $dari }}"></div>
    <div><label>Sampai</label><input type="date" name="sampai" value="{{ $sampai }}"></div>
    <button>Filter</button>
    <a class="btn" style="padding:9px 14px" href="{{ route('penjualan.excel', request()->query()) }}">Export Excel</a>
    <a class="btn" style="padding:9px 14px;background:#7c3aed" href="{{ route('penjualan.pdf', request()->query()) }}">Export PDF</a>
  </form>
  @error('sampai')<span class="err">{{ $message }}</span>@enderror
</div>
<div class="card">
  <table>
    <tr><th>Nomor</th><th>Tanggal</th><th>Kasir</th><th>Item</th><th>Total</th></tr>
    @foreach($sales as $s)
    <tr>
      <td>{{ $s->nomor }}</td><td>{{ $s->tanggal->format('d-m-Y H:i') }}</td>
      <td>{{ $s->kasir?->name ?? '-' }}</td>
      <td>{{ $s->items->map(fn($i) => $i->product->nama.' x'.$i->qty)->implode(', ') }}</td>
      <td>Rp {{ number_format($s->total,0,',','.') }}</td>
    </tr>
    @endforeach
  </table>
  {{ $sales->links() }}
</div>
@endsection
