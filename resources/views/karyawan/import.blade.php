@extends('layouts.app')
@section('content')
<h1>Import Karyawan</h1>
<div class="card">
  <p style="font-size:14px;margin-bottom:10px">Format CSV/XLSX dengan kolom header: <code>name, email, password</code> (password opsional, default: karyawan123)</p>
  <form method="post" enctype="multipart/form-data">
    @csrf
    <input type="file" name="file" accept=".csv,.xlsx" required>
    @error('file')<span class="err">{{ $message }}</span>@enderror
    <br><br><button>Import</button>
  </form>
</div>
@endsection
