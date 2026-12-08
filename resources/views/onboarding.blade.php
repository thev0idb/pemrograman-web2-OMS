<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><title>Daftar — OMS</title>
<style>body{font-family:Arial;background:#f4f6f8;display:flex;justify-content:center;padding:40px 0}
form{background:#fff;padding:30px;border-radius:8px;width:460px}
input,select{display:block;width:100%;margin:6px 0;padding:9px;border:1px solid #cbd5e1;border-radius:6px}
button{width:100%;padding:10px;background:#2563eb;color:#fff;border:none;border-radius:6px}
.err{color:#dc2626;font-size:12px}label{font-weight:600;font-size:13px}</style></head>
<body><form method="post">
@csrf
<h2>Pendaftaran Toko</h2>
<label>Nama Perusahaan</label>
<input name="nama_perusahaan" value="{{ old('nama_perusahaan') }}" required>
@error('nama_perusahaan')<span class="err">{{ $message }}</span>@enderror
<label>Nama Pemilik</label>
<input name="nama_pemilik" value="{{ old('nama_pemilik') }}" required>
@error('nama_pemilik')<span class="err">{{ $message }}</span>@enderror
<label>Email (jadi akun admin)</label>
<input type="email" name="email" value="{{ old('email') }}" required>
@error('email')<span class="err">{{ $message }}</span>@enderror
<label>Password</label>
<input type="password" name="password" required>
@error('password')<span class="err">{{ $message }}</span>@enderror
<label>Konfirmasi Password</label>
<input type="password" name="password_confirmation" required>
<label>Jumlah Karyawan</label>
<input type="number" name="jumlah_karyawan" min="1" value="{{ old('jumlah_karyawan') }}" required>
@error('jumlah_karyawan')<span class="err">{{ $message }}</span>@enderror
<label>Jenis Barang yang Dijual (pisahkan koma)</label>
<input name="jenis_barang_str" value="{{ old('jenis_barang_str') }}" placeholder="contoh: makanan, minuman, algitat tulis" required>
@error('jenis_barang')<span class="err">{{ $message }}</span>@enderror
<label>Database</label>
<select name="db_driver" id="db_driver">
  <option value="sqlite">SQLite (disediakan, tanpa setup)</option>
  <option value="mysql">MySQL</option>
  <option value="pgsql">PostgreSQL / Supabase / Neon</option>
</select>
<div id="db_fields" style="display:none">
  <label>Host</label><input name="db_host" placeholder="db.xxxx.supabase.co">
  <label>Port</label><input name="db_port" placeholder="5432">
  <label>Nama Database</label><input name="db_database">
  <label>Username</label><input name="db_username">
  <label>Password</label><input type="password" name="db_password">
</div>
@error('db_driver')<span class="err">{{ $message }}</span>@enderror
<button style="margin-top:16px">Daftar & Buat Database</button>
<script>
document.getElementById('db_driver').addEventListener('change', e => {
  document.getElementById('db_fields').style.display = e.target.value === 'sqlite' ? 'none' : 'block';
});
</script>
</form></body></html>
