@extends('layouts.app')
@section('content')
<h1>Tambah Karyawan</h1>
<div class="card">
  <form method="post" action="{{ route('karyawan.store') }}">
    @csrf
    <label for="name">Nama</label>
    <input id="name" type="text" name="name" value="{{ old('name') }}" maxlength="100" required>
    @error('name')<span class="err">{{ $message }}</span>@enderror

    <label for="email">Email</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" required>
    @error('email')<span class="err">{{ $message }}</span>@enderror

    <label for="password">Password</label>
    <input id="password" type="password" name="password" minlength="8" required>
    @error('password')<span class="err">{{ $message }}</span>@enderror

    <label for="password_confirmation">Konfirmasi Password</label>
    <input id="password_confirmation" type="password" name="password_confirmation" minlength="8" required>

    <br><br>
    <button type="submit">Simpan Karyawan</button>
    <a class="btn btn-gray" style="padding:8px 10px;text-decoration:none" href="{{ route('karyawan.index') }}">Batal</a>
  </form>
</div>
@endsection
