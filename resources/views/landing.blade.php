<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>OMS - Open Stock Management System</title>
  <style>
    * { box-sizing: border-box; }
    body { margin: 0; font-family: 'Segoe UI', Arial, sans-serif; color: #172033; background: #f8fafc; }
    header, main, footer { width: min(1080px, calc(100% - 40px)); margin: auto; }
    header { display: flex; justify-content: space-between; align-items: center; padding: 22px 0; }
    .brand { font-size: 20px; font-weight: 700; color: #1e293b; text-decoration: none; }
    nav { display: flex; gap: 18px; align-items: center; }
    nav a { color: #334155; text-decoration: none; font-size: 14px; }
    .button { display: inline-block; padding: 11px 18px; color: white; background: #2563eb; border-radius: 7px; text-decoration: none; font-weight: 600; }
    .hero { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 36px; align-items: center; padding: 90px 0 76px; }
    .eyebrow { color: #2563eb; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
    h1 { margin: 12px 0 18px; font-size: clamp(36px, 5vw, 56px); line-height: 1.1; }
    .hero p, .section-intro { color: #64748b; font-size: 17px; line-height: 1.7; }
    .hero .button { margin-top: 12px; }
    .hero-card { padding: 28px; background: #1e293b; border-radius: 16px; color: white; box-shadow: 0 18px 40px #0f172a20; }
    .hero-card span { display: block; padding: 15px 0; border-bottom: 1px solid #ffffff25; }
    .hero-card span:last-child { border: 0; }
    section { padding: 36px 0 72px; }
    h2 { margin: 0 0 12px; font-size: 30px; }
    .section-intro { max-width: 650px; margin: 0 0 24px; font-size: 15px; }
    .features { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
    .feature { padding: 22px; background: white; border: 1px solid #e2e8f0; border-radius: 10px; }
    .feature h3 { margin: 0 0 8px; font-size: 17px; }
    .feature p { margin: 0; color: #64748b; font-size: 14px; line-height: 1.6; }
    footer { padding: 20px 0 28px; border-top: 1px solid #e2e8f0; color: #64748b; font-size: 13px; }
    @media (max-width: 700px) {
      .hero { grid-template-columns: 1fr; padding: 55px 0; }
      .features { grid-template-columns: 1fr; }
      nav { gap: 12px; }
    }
  </style>
</head>
<body>
  <header>
    <a class="brand" href="{{ route('landing') }}">OMS</a>
    <nav aria-label="Navigasi utama">
      <a href="#fitur">Fitur</a>
      <a href="{{ route('login') }}">Masuk</a>
      <a class="button" href="{{ route('onboarding.create') }}">Daftar Toko</a>
    </nav>
  </header>
  <main>
    <div class="hero">
      <div>
        <span class="eyebrow">Open Stock Management System</span>
        <h1>Kelola stok dan operasional toko dengan lebih mudah.</h1>
        <p>OMS membantu usaha Anda mencatat produk, memantau persediaan, mengelola penjualan, dan mengatur karyawan dalam satu sistem.</p>
        <a class="button" href="{{ route('onboarding.create') }}">Mulai Kelola Toko</a>
      </div>
      <div class="hero-card" aria-label="Fitur OMS">
        <span>01 &nbsp; Data produk dan persediaan</span>
        <span>02 &nbsp; Pencatatan dan laporan penjualan</span>
        <span>03 &nbsp; Pengelolaan akun karyawan</span>
      </div>
    </div>
    <section id="fitur">
      <h2>Satu tempat untuk operasional harian</h2>
      <p class="section-intro">Lihat informasi penting usaha Anda dan kelola aktivitas toko tanpa berpindah-pindah alat.</p>
      <div class="features">
        <article class="feature">
          <h3>Produk &amp; Stok</h3>
          <p>Catat produk, pantau jumlah persediaan, dan kelola stok masuk maupun keluar.</p>
        </article>
        <article class="feature">
          <h3>Penjualan</h3>
          <p>Rekap transaksi dan lihat ringkasan penjualan untuk membantu memantau usaha.</p>
        </article>
        <article class="feature">
          <h3>Karyawan</h3>
          <p>Atur akun dan status karyawan sesuai kebutuhan operasional toko Anda.</p>
        </article>
      </div>
    </section>
  </main>
  <footer>OMS - Open Stock Management System</footer>
</body>
</html>
