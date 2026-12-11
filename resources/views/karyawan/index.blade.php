@extends('layouts.app')
@section('content')
<h1>Karyawan
  @if(auth()->user()->role === 'admin')
    <a class="btn" style="padding:6px 12px;font-size:13px" href="{{ route('karyawan.create') }}">Tambah Karyawan</a>
  @endif
  <a class="btn" style="padding:6px 12px;font-size:13px" href="{{ route('karyawan.import') }}">Import CSV/XLSX</a>
</h1>
<div class="card">
  <table>
    <tr><th>Nama</th><th>Username (Email)</th><th>Status</th><th>Ubah Kredensial</th><th></th></tr>
    @foreach($karyawans as $k)
    <tr>
      <td>{{ $k->name }}</td><td>{{ $k->email }}</td>
      <td><span style="color:{{ $k->status === 'aktif' ? '#166534' : '#991b1b' }}">{{ $k->status }}</span></td>
      <td>
        <form method="post" action="{{ route('karyawan.credentials', $k) }}" style="display:flex;gap:6px">
          @csrf @method('PATCH')
          <input type="email" name="email" value="{{ $k->email }}" required>
          <input type="password" name="password" placeholder="Password baru (opsional)">
          <input type="password" name="password_confirmation" placeholder="Konfirmasi">
          <button>Simpan</button>
        </form>
        @error('email')<span class="err">{{ $message }}</span>@enderror
        @error('password')<span class="err">{{ $message }}</span>@enderror
      </td>
      <td>
        <form method="post" action="{{ route('karyawan.status', $k) }}">
          @csrf @method('PATCH')
          <input type="hidden" name="status" value="{{ $k->status === 'aktif' ? 'resign' : 'aktif' }}">
          <button class="{{ $k->status === 'aktif' ? 'btn-danger' : 'btn-gray' }}">{{ $k->status === 'aktif' ? 'Resign' : 'Aktifkan' }}</button>
        </form>
      </td>
    </tr>
    @endforeach
  </table>
  {{ $karyawans->links() }}
</div>
@endsection
