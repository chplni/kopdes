<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KOPDES - Koperasi Desa Merah Putih</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700;800&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background-color: #ffffff; color: #333; overflow-x: hidden; }
        .font-serif-elegant { font-family: 'Cinzel', serif; }

        .hero { position: relative; height: 100vh; min-height: 600px; display: flex; align-items: center; }
        .hero-bg { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; object-position: right center; z-index: 0; }
        .hero-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to right, rgba(255,255,255,1) 0%, rgba(255,255,255,0.9) 40%, rgba(255,255,255,0) 70%); z-index: 1; }
        .hero-content { position: relative; z-index: 2; max-width: 1200px; margin: 0 auto; padding: 0 24px; width: 100%; }
        .hero-text-wrapper { max-width: 550px; }
        .hero-title { font-size: 56px; font-weight: 700; line-height: 1.1; color: #111827; margin-bottom: 24px; letter-spacing: 1px; }
        .hero-title span { color: #dc2626; display: block; }
        .hero-desc-wrapper { border-left: 4px solid #dc2626; padding-left: 16px; margin-bottom: 40px; }
        .hero-desc { font-size: 18px; color: #4b5563; line-height: 1.6; font-weight: 500; }
        .btn-hero { display: inline-flex; align-items: center; gap: 16px; background-color: #dc2626; color: white; padding: 16px 32px; border-radius: 50px; text-decoration: none; font-weight: 700; font-size: 14px; letter-spacing: 0.5px; transition: all 0.3s ease; box-shadow: 0 10px 20px rgba(220, 38, 38, 0.3); }
        .btn-hero:hover { background-color: #b91c1c; transform: translateY(-2px); }
        .btn-icon { background-color: white; color: #dc2626; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }

        .section-padding { padding: 80px 24px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .bg-gray-50 { background-color: #f9fafb; }
        .bg-white { background-color: #ffffff; }
        .text-center { text-align: center; }
        .section-title { font-size: 40px; font-weight: 700; color: #111827; margin-bottom: 16px; }
        .section-title span { color: #dc2626; }
        .section-subtitle { color: #4b5563; margin-bottom: 48px; font-size: 16px; }

        .grid-units { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; }
        .card { background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 32px; display: flex; flex-direction: column; transition: 0.3s; }
        .card:hover { border-color: #dc2626; transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.08); }
        .card-icon { font-size: 36px; margin-bottom: 16px; }
        .card-title { font-size: 24px; font-weight: 700; color: #111827; margin-bottom: 12px; }
        .card-desc { font-size: 14px; color: #6b7280; line-height: 1.6; margin-bottom: 24px; flex-grow: 1; }
        .card-link { color: #dc2626; font-weight: 600; font-size: 14px; text-decoration: none; display: flex; align-items: center; gap: 8px; }
        .card-link:hover { color: #b91c1c; }

        @media (max-width: 768px) {
            .hero-overlay { background: linear-gradient(to right, rgba(255,255,255,1) 0%, rgba(255,255,255,0.95) 80%, rgba(255,255,255,0.8) 100%); }
            .hero-title { font-size: 40px; }
            .hero-desc { font-size: 16px; }
        }
    </style>
</head>
<body>

<section id="beranda" class="hero">
    <img src="{{ asset('images/kopdes-hero.png') }}" alt="Kopdes Background" class="hero-bg">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="hero-text-wrapper">
            <h1 class="hero-title font-serif-elegant">
                Sistem Informasi
                <span>Koperasi Desa</span>
            </h1>
            <div class="hero-desc-wrapper">
                <p class="hero-desc">
                    Terintegrasi Tujuh Unit Usaha. Membangun desa yang lebih maju, mandiri, dan sejahtera melalui digitalisasi koperasi.
                </p>
            </div>
            <a href="{{ route('login') }}" class="btn-hero">
                LOGIN
                <span class="btn-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                </span>
            </a>
        </div>
    </div>
</section>

<section id="fitur" class="section-padding bg-gray-50">
    <div class="container">
        <div class="text-center">
            <h2 class="section-title font-serif-elegant">Tujuh <span>Unit Usaha</span></h2>
            <p class="section-subtitle">Jelajahi setiap unit usaha yang kami kelola untuk memenuhi kebutuhan Anda.</p>
        </div>

        <div class="grid-units">
            @php
            $units = [
                ['icon'=>'🛒','nama'=>'Gerai Sembako','desc'=>'Penyediaan produk sembako, pengelolaan stok, dan transaksi penjualan harian untuk warga desa.','link'=>'Lihat Katalog Belanja', 'url'=>route('katalog')], // Ke Katalog
                ['icon'=>'💰','nama'=>'Simpan Pinjam','desc'=>'Layanan simpanan pokok, wajib, sukarela, serta pengelolaan pinjaman dan angsuran anggota.','link'=>'Masuk untuk Info', 'url'=>route('login')], // Ke Login
                ['icon'=>'🏥','nama'=>'Klinik Desa','desc'=>'Pelayanan kesehatan dasar, manajemen pasien, jadwal dokter, dan pencatatan rekam medis.','link'=>'Masuk untuk Jadwal', 'url'=>route('login')], // Ke Login
                ['icon'=>'💊','nama'=>'Apotek Desa','desc'=>'Penyediaan obat-obatan, pengelolaan stok, resep, dan penjualan obat yang terintegrasi.','link'=>'Masuk untuk Cek Obat', 'url'=>route('login')], // Ke Login
                ['icon'=>'📦','nama'=>'Pergudangan','desc'=>'Manajemen barang masuk/keluar, pencatatan batch, penataan rak, dan monitoring suhu cold storage.','link'=>'Masuk untuk Layanan', 'url'=>route('login')], // Ke Login
                ['icon'=>'🚚','nama'=>'Logistik & Distribusi','desc'=>'Pengelolaan pengiriman, penugasan kurir, pelacakan status (tracking), dan penentuan rute.','link'=>'Masuk untuk Cek Resi', 'url'=>route('login')], // Ke Login
                ['icon'=>'🏢','nama'=>'Administrasi Kantor','desc'=>'Pusat data anggota, persiapan RAT, perhitungan SHU, dan pembuatan laporan ringkas koperasi.','link'=>'Masuk untuk Informasi', 'url'=>route('login')], // Ke Login
            ];
            @endphp

            @foreach($units as $unit)
            <div class="card">
                <div class="card-icon">{{ $unit['icon'] }}</div>
                <h3 class="card-title font-serif-elegant">{{ $unit['nama'] }}</h3>
                <p class="card-desc">{{ $unit['desc'] }}</p>
                <a href="{{ $unit['url'] }}" class="card-link">
                    {{ $unit['link'] }} <span>→</span>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section id="tentang" class="section-padding bg-white">
    <div class="container" style="max-width: 800px; text-align: center;">
        <h2 class="section-title font-serif-elegant">Tentang <span>KOPDES</span></h2>
        <div style="width: 100px; height: 4px; background-color: #dc2626; margin: 0 auto 40px auto;"></div>
        <p style="font-size: 20px; color: #374151; line-height: 1.6; margin-bottom: 24px; font-weight: 300;">
            KOPDES adalah wujud nyata transformasi digital <strong style="font-weight: 600; color: #111827;">Koperasi Desa Merah Putih</strong>. Kami menyatukan tujuh unit usaha dalam satu ekosistem yang saling terhubung.
        </p>
        <p style="color: #4b5563; line-height: 1.8; margin-bottom: 48px;">
            Dari melayani kebutuhan sehari-hari warga, menyediakan akses permodalan, hingga menjaga kesehatan desa — semuanya dirancang untuk kesejahteraan bersama. Sistem ini memastikan transparansi, efisiensi, dan kemudahan akses bagi seluruh pengurus, anggota, dan masyarakat umum.
        </p>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 24px;">
            <div style="background: #f9fafb; border: 1px solid #e5e7eb; padding: 32px; border-radius: 12px;">
                <h4 style="color: #dc2626; font-size: 36px; font-weight: 700; margin-bottom: 8px;" class="font-serif-elegant">7</h4>
                <p style="color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">Unit Usaha Terintegrasi</p>
            </div>
            <div style="background: #f9fafb; border: 1px solid #e5e7eb; padding: 32px; border-radius: 12px;">
                <h4 style="color: #dc2626; font-size: 36px; font-weight: 700; margin-bottom: 8px;" class="font-serif-elegant">100%</h4>
                <p style="color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">Untuk Kesejahteraan Desa</p>
            </div>
            <div style="background: #f9fafb; border: 1px solid #e5e7eb; padding: 32px; border-radius: 12px;">
                <h4 style="color: #dc2626; font-size: 36px; font-weight: 700; margin-bottom: 8px;" class="font-serif-elegant">1</h4>
                <p style="color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">Platform Terpadu</p>
            </div>
        </div>
    </div>
</section>

<footer style="background-color: #111827; padding: 40px 24px; border-top: 1px solid #7f1d1d;">
    <div class="container" style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center;">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
            <span style="font-size: 24px;">🏪</span>
            <span style="color: white; font-weight: 700; font-size: 20px; letter-spacing: 2px;" class="font-serif-elegant">KOPDES</span>
        </div>
        <p style="color: #9ca3af; font-size: 14px; margin: 0;">
            &copy; {{ date('Y') }} Koperasi Desa Merah Putih. Hak Cipta Dilindungi.
        </p>
        <div style="display: flex; gap: 16px; margin-top: 16px;">
            <a href="#" style="color: #9ca3af; text-decoration: none; font-size: 14px;">Kebijakan Privasi</a>
            <a href="#" style="color: #9ca3af; text-decoration: none; font-size: 14px;">Syarat & Ketentuan</a>
        </div>
    </div>
</footer>

</body>
</html>