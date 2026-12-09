<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Sembako - KOPDES</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
        body { background-color: #f3f4f6; color: #1f2937; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { color: #b91c1c; font-size: 32px; }
        .container { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; max-width: 1200px; margin: 0 auto; }
        
        /* Produk */
        .grid-produk { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 15px; }
        .card { background: white; padding: 15px; border-radius: 12px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center; }
        .card img { width: 100%; height: 120px; object-fit: cover; border-radius: 8px; margin-bottom: 10px; }
        .card h3 { font-size: 16px; margin-bottom: 5px; }
        .card p { color: #b91c1c; font-weight: bold; font-size: 18px; margin-bottom: 10px; }
        .btn-beli { background: #b91c1c; color: white; border: none; padding: 8px 15px; border-radius: 20px; cursor: pointer; font-weight: bold; width: 100%; }
        .btn-beli:hover { background: #7f1d1d; }

        /* Keranjang */
        .keranjang { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); height: fit-content; position: sticky; top: 20px; }
        .keranjang h2 { font-size: 20px; border-bottom: 2px solid #f3f4f6; padding-bottom: 10px; margin-bottom: 15px; }
        .item-keranjang { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 14px; }
        .total { border-top: 2px solid #f3f4f6; margin-top: 15px; padding-top: 15px; display: flex; justify-content: space-between; font-weight: bold; font-size: 18px; }
        .btn-checkout { background: #16a34a; color: white; border: none; padding: 12px; border-radius: 8px; width: 100%; margin-top: 15px; font-weight: bold; font-size: 16px; cursor: pointer; }
        
        /* Alert */
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: bold; }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-error { background: #fee2e2; color: #991b1b; }

        @media (max-width: 768px) { .container { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

    <div class="header">
        <h1>Katalog Sembako Kopdes</h1>
        <p>Belanja kebutuhan pokok langsung dari koperasi desa.</p>
        <a href="{{ route('home') }}" style="color: #6b7280; text-decoration: none; font-size: 14px;">&larr; Kembali ke Beranda</a>
    </div>

    <div class="container">
        <!-- KOLOM KIRI: DAFTAR PRODUK -->
        <div>
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            <div class="grid-produk">
                @foreach($produks as $p)
                    <div class="card">
                        @if($p->gambar)
                            <img src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->nama_produk }}">
                        @else
                            <div style="height: 120px; background: #e5e7eb; border-radius: 8px; margin-bottom: 10px; display: flex; align-items: center; justify-content: center; color: #9ca3af;">No Image</div>
                        @endif
                        <h3>{{ $p->nama_produk }}</h3>
                        <p>Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</p>
                        <p style="font-size: 12px; color: #6b7280; margin-bottom: 10px;">Sisa: {{ $p->stok }} {{ $p->satuan }}</p>
                        <button onclick="tambahKeKeranjang({{ $p->id }}, '{{ addslashes($p->nama_produk) }}', {{ $p->harga_jual }}, {{ $p->stok }})" class="btn-beli">+ Keranjang</button>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- KOLOM KANAN: KERANJANG -->
        <div class="keranjang">
            <h2>Keranjang Belanja</h2>
            <div id="list-keranjang">
                <p style="color: #9ca3af; text-align: center;">Belum ada barang.</p>
            </div>
            
            <div class="total">
                <span>Total:</span>
                <span id="total-harga">Rp 0</span>
            </div>

            <form action="{{ route('katalog.checkout') }}" method="POST" id="form-checkout">
                @csrf
                <input type="hidden" name="cart" id="input-cart">
                <button type="button" onclick="prosesCheckout()" class="btn-checkout">Beli Sekarang</button>
            </form>
        </div>
    </div>

    <script>
        let keranjang = [];

        function tambahKeKeranjang(id, nama, harga, stokMaksimal) {
            let item = keranjang.find(i => i.id === id);
            if (item) {
                if (item.qty < stokMaksimal) { item.qty++; } 
                else { alert('Stok tidak mencukupi!'); }
            } else {
                keranjang.push({ id: id, nama: nama, harga_jual: harga, qty: 1, max: stokMaksimal });
            }
            renderKeranjang();
        }

        function hapusItem(id) {
            keranjang = keranjang.filter(i => i.id !== id);
            renderKeranjang();
        }

        function renderKeranjang() {
            const list = document.getElementById('list-keranjang');
            const totalEl = document.getElementById('total-harga');
            list.innerHTML = '';
            let total = 0;

            if (keranjang.length === 0) {
                list.innerHTML = '<p style="color: #9ca3af; text-align: center;">Belum ada barang.</p>';
            } else {
                keranjang.forEach(item => {
                    let subtotal = item.harga_jual * item.qty;
                    total += subtotal;
                    list.innerHTML += `
                        <div class="item-keranjang">
                            <div>
                                <div style="font-weight:bold;">${item.nama}</div>
                                <div style="color:#6b7280;">${item.qty} x Rp ${item.harga_jual.toLocaleString()}</div>
                            </div>
                            <div style="text-align:right;">
                                <div style="font-weight:bold; color:#b91c1c;">Rp ${subtotal.toLocaleString()}</div>
                                <button onclick="hapusItem(${item.id})" style="background:none; border:none; color:red; font-size:12px; cursor:pointer;">Hapus</button>
                            </div>
                        </div>
                    `;
                });
            }
            totalEl.innerText = 'Rp ' + total.toLocaleString();
        }

        function prosesCheckout() {
            if (keranjang.length === 0) {
                alert('Keranjang belanja masih kosong!');
                return;
            }
            document.getElementById('input-cart').value = JSON.stringify(keranjang);
            document.getElementById('form-checkout').submit();
        }
    </script>
</body>
</html>