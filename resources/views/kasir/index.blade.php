<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kasir Gerai Sembako</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- KOLOM KIRI: Daftar Produk -->
            <div class="md:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="font-bold text-lg mb-4">Pilih Produk</h3>
                
                @if(session('error'))
                    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">{{ session('error') }}</div>
                @endif

                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($produks as $p)
                        <div class="border p-3 rounded-xl hover:shadow-md transition cursor-pointer" onclick="tambahKeKeranjang({{ $p->id }}, '{{ addslashes($p->nama_produk) }}', {{ $p->harga_jual }}, {{ $p->stok }})">
                            @if($p->gambar)
                                <img src="{{ asset('storage/' . $p->gambar) }}" class="w-full h-24 object-cover rounded-lg mb-2">
                            @else
                                <div class="w-full h-24 bg-gray-200 rounded-lg mb-2 flex items-center justify-center text-gray-400">No Image</div>
                            @endif
                            <h4 class="font-bold text-sm text-gray-800 truncate">{{ $p->nama_produk }}</h4>
                            <p class="text-red-600 font-bold text-sm">Rp {{ number_format($p->harga_jual) }}</p>
                            <p class="text-xs text-gray-500">Sisa Stok: {{ $p->stok }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- KOLOM KANAN: Keranjang Belanja -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col h-[600px]">
                <h3 class="font-bold text-lg mb-4 border-b pb-2">Keranjang</h3>
                
                <div id="keranjang-list" class="flex-1 overflow-y-auto space-y-3">
                    <p id="empty-cart" class="text-gray-400 text-center mt-10">Keranjang masih kosong.</p>
                </div>

                <div class="border-t pt-4 mt-4">
                    <div class="flex justify-between items-center mb-4">
                        <span class="font-bold text-gray-600">Total:</span>
                        <span class="font-bold text-2xl text-red-600" id="total-harga">Rp 0</span>
                    </div>
                    
                    <form action="{{ route('kasir.store') }}" method="POST" id="form-transaksi">
                        @csrf
                        <input type="hidden" name="cart" id="input-cart">
                        <button type="button" onclick="prosesTransaksi()" class="w-full bg-red-700 text-white font-bold py-3 rounded-xl shadow hover:bg-red-800 transition">
                            Proses Pembayaran
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <script>
        let keranjang = [];

        function tambahKeKeranjang(id, nama, harga, stokMaksimal) {
            let item = keranjang.find(i => i.id === id);
            
            if (item) {
                if (item.qty < stokMaksimal) {
                    item.qty++;
                } else {
                    alert('Stok tidak mencukupi!');
                }
            } else {
                keranjang.push({ id: id, nama: nama, harga_jual: harga, qty: 1, max: stokMaksimal });
            }
            renderKeranjang();
        }

        function hapusDariKeranjang(id) {
            keranjang = keranjang.filter(i => i.id !== id);
            renderKeranjang();
        }

        function renderKeranjang() {
            const list = document.getElementById('keranjang-list');
            const emptyMsg = document.getElementById('empty-cart');
            const totalEl = document.getElementById('total-harga');
            list.innerHTML = '';
            let total = 0;

            if (keranjang.length === 0) {
                list.innerHTML = '<p id="empty-cart" class="text-gray-400 text-center mt-10">Keranjang masih kosong.</p>';
            } else {
                keranjang.forEach(item => {
                    let subtotal = item.harga_jual * item.qty;
                    total += subtotal;
                    
                    list.innerHTML += `
                        <div class="flex justify-between items-center bg-gray-50 p-3 rounded-lg border border-gray-100">
                            <div>
                                <p class="font-bold text-sm text-gray-800">${item.nama}</p>
                                <p class="text-xs text-gray-500">${item.qty} x Rp ${item.harga_jual.toLocaleString()}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-sm text-red-600">Rp ${subtotal.toLocaleString()}</p>
                                <button onclick="hapusDariKeranjang(${item.id})" class="text-xs text-red-500 hover:underline mt-1">Hapus</button>
                            </div>
                        </div>
                    `;
                });
            }
            totalEl.innerText = 'Rp ' + total.toLocaleString();
        }

        function prosesTransaksi() {
            if (keranjang.length === 0) {
                alert('Keranjang belanja masih kosong!');
                return;
            }
            document.getElementById('input-cart').value = JSON.stringify(keranjang);
            document.getElementById('form-transaksi').submit();
        }
    </script>
</x-app-layout>