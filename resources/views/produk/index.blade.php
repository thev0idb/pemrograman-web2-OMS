@extends('layouts.app')
@section('content')
<h1>Produk & Stok</h1>
<div class="card">
  <strong>Tambah Produk</strong>
  <form method="post" action="{{ route('produk.store') }}" class="grid" style="margin-top:8px">
    @csrf
    <div><label>Kode</label><input name="kode" value="{{ old('kode') }}" required>@error('kode')<span class="err">{{ $message }}</span>@enderror</div>
    <div><label>Nama</label><input name="nama" value="{{ old('nama') }}" required>@error('nama')<span class="err">{{ $message }}</span>@enderror</div>
    <div><label>Kategori</label><input name="kategori" required>@error('kategori')<span class="err">{{ $message }}</span>@enderror</div>
    <div><label>Harga</label><input type="number" name="harga" min="0" required>@error('harga')<span class="err">{{ $message }}</span>@enderror</div>
    <div><label>Stok Awal</label><input type="number" name="stok" min="0" value="0" required>@error('stok')<span class="err">{{ $message }}</span>@enderror</div>
    <div><label>&nbsp;</label><button>Simpan</button></div>
  </form>
</div>
<div class="card">
  <strong>Import Produk CSV/XLSX</strong>
  <p style="font-size:13px;margin:6px 0">Header kolom: <code>kode, nama, kategori, stok, harga</code>.</p>
  <form method="post" action="{{ route('produk.import') }}" enctype="multipart/form-data">
    @csrf
    <input type="file" name="file" accept=".csv,.xlsx" required>
    <button type="submit">Import Produk</button>
    @error('file')<span class="err">{{ $message }}</span>@enderror
  </form>
</div>
<div class="card">
  <strong>Stok Masuk / Penjualan Barang</strong>
  <form method="post" class="grid" style="margin-top:8px">
    @csrf
    <div><label>Produk</label><select name="product_id">@foreach($products as $p)<option value="{{ $p->id }}">{{ $p->nama }} (stok: {{ $p->stok }})</option>@endforeach</select></div>
    <div><label>Jumlah</label><input type="number" name="jumlah" min="1" required>@error('jumlah')<span class="err">{{ $message }}</span>@enderror</div>
    <div><label>Keterangan</label><input name="keterangan" placeholder="Contoh: Penjualan tunai"></div>
    <div><label>&nbsp;</label><button formaction="{{ route('stok.in') }}">Masuk</button></div>
    <div><label>&nbsp;</label><button class="btn-danger" formaction="{{ route('stok.out') }}">Jual / Keluar</button></div>
  </form>
</div>
<div class="card">
  <table><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Stok</th><th>Harga</th><th></th></tr>
  @foreach($products as $p)
  <tr>
    <td>{{ $p->kode }}</td><td>{{ $p->nama }}</td><td>{{ $p->kategori }}</td>
    <td style="color:{{ $p->stok < 10 ? '#dc2626' : '#166534' }}">{{ $p->stok }}</td>
    <td>Rp {{ number_format($p->harga,0,',','.') }}</td>
    <td>
      <form method="post" action="{{ route('produk.destroy', $p) }}" onsubmit="return confirm('Hapus produk?')">@csrf @method('DELETE')<button class="btn-danger">Hapus</button></form>
    </td>
  </tr>
  @endforeach
  </table>
  {{ $products->links() }}
</div>
@endsection
