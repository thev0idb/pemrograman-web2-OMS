@extends('layouts.app')
@section('content')
<h1>Dashboard</h1>
<div class="grid">
  <div class="card"><strong>Total Penjualan Bulan Ini</strong><h3>Rp {{ number_format($totalPenjualan,0,',','.') }}</h3></div>
  <div class="card"><strong>Stok Menipis (&lt;10)</strong>
    @forelse($stokMenipis as $p)<div>{{ $p->nama }} — {{ $p->stok }}</div>@empty<div>Tidak ada</div>@endforelse
  </div>
</div>
<div class="card">
  <strong>Grafik Penjualan 30 Hari Terakhir</strong>
  <canvas id="grafik" height="90"></canvas>
</div>
<div class="card">
  <strong>Barang Terlaris</strong>
  <table><tr><th>Barang</th><th>Qty</th></tr>
  @foreach($terlaris as $t)<tr><td>{{ $t->nama }}</td><td>{{ $t->qty }}</td></tr>@endforeach
  </table>
</div>
<script>
new Chart(document.getElementById('grafik'), {
  type: 'line',
  data: {
    labels: @json($grafik['label']),
    datasets: [{ label: 'Penjualan (Rp)', data: @json($grafik['nilai']), borderColor: '#2563eb', tension: 0.3 }]
  },
  options: { plugins: { legend: { display: false } } }
});
</script>
@endsection
