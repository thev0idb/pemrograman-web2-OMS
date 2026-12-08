<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><title>Login — OMS</title>
<style>body{font-family:Arial;background:#f4f6f8;display:flex;justify-content:center;padding-top:80px}
form{background:#fff;padding:30px;border-radius:8px;width:320px}
input{display:block;width:100%;margin:8px 0;padding:9px;border:1px solid #cbd5e1;border-radius:6px}
button{width:100%;padding:10px;background:#2563eb;color:#fff;border:none;border-radius:6px}
.err{color:#dc2626;font-size:12px}.ok{background:#dcfce7;color:#166534;padding:8px;border-radius:6px;font-size:13px}</style></head>
<body><form method="post">
@csrf
<h2>Login OMS</h2>
@if(session('success'))<p class="ok">{{ session('success') }}</p>@endif
<input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
@error('email')<span class="err">{{ $message }}</span>@enderror
<input type="password" name="password" placeholder="Password" required>
<button>Masuk</button>
<p style="font-size:13px;margin-top:12px">Belum punya akun? <a href="{{ route('onboarding.create') }}">Daftarkan tokomu</a></p>
</form></body></html>
