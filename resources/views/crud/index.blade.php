<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Unit: {{ ucfirst($t) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <!-- Notifikasi Sukses -->
                @if(session('success'))
                    <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4 font-semibold">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold text-gray-800">Daftar {{ ucfirst($t) }}</h3>
                    
                    <div class="flex gap-2">
                        <!-- Tombol Khusus Kasir Sembako -->
                        @if($t === 'sembako')
                            <a href="{{ route('kasir.index') }}" style="background-color: #1d4ed8; color: #ffffff; text-decoration: none;" class="px-5 py-2 rounded-xl font-bold shadow-md hover:opacity-90 transition inline-block">
                                🧾 Buka Kasir
                            </a>
                        @endif

                        <!-- Tombol Tambah Data -->
                        <a href="{{ route('crud.create', ['unit' => $unit, 't' => $t]) }}" style="background-color: #b91c1c; color: #ffffff; text-decoration: none;" class="px-5 py-2 rounded-xl font-bold shadow-md hover:opacity-90 transition inline-block">
                            + Tambah Data
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-gray-700">
                                <th class="border p-3">No</th>
                                @foreach($fields as $fieldName => $type)
                                    <th class="border p-3 capitalize">{{ str_replace('_', ' ', $fieldName) }}</th>
                                @endforeach
                                <th class="border p-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $index => $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="border p-3">{{ $index + 1 }}</td>
                                    
                                    @foreach($fields as $fieldName => $type)
                                        <td class="border p-3">
                                            @if($type === 'img')
                                                @if($item->$fieldName)
                                                    <img src="{{ asset('storage/' . $item->$fieldName) }}" alt="Gambar" class="w-16 h-16 object-cover rounded-md shadow">
                                                @else
                                                    -
                                                @endif
                                            @elseif(in_array($fieldName, ['jumlah_pinjaman', 'sisa_pinjaman', 'harga_beli', 'harga_jual', 'harga']))
                                                Rp {{ number_format($item->$fieldName ?? 0, 0, ',', '.') }}
                                            @else
                                                {{ $item->$fieldName ?? '-' }}
                                            @endif
                                        </td>
                                    @endforeach

                                    <td class="border p-3">
                                        <div class="flex items-center gap-3">
                                            <!-- Tombol Bayar (Khusus Simpan Pinjam) -->
                                            @if($t === 'simpanpinjam' && $item->status === 'Belum Lunas')
                                                <button type="button" onclick="bukaModalBayar({{ $item->id }}, {{ $item->sisa_pinjaman }})" class="bg-green-600 text-white px-3 py-1 rounded text-sm font-bold hover:bg-green-700">
                                                    Bayar
                                                </button>
                                            @endif

                                            <!-- Tombol Edit -->
                                            <a href="{{ route('crud.edit', ['unit' => $unit, 't' => $t, 'id' => $item->id]) }}" class="text-blue-600 font-bold hover:underline text-sm">
                                                Edit
                                            </a>

                                            <!-- Tombol Hapus -->
                                            <form action="{{ route('crud.destroy', ['unit' => $unit, 't' => $t, 'id' => $item->id]) }}" method="POST" onsubmit="return confirm('Hapus data ini?');" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 font-bold hover:underline text-sm">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ count($fields) + 2 }}" class="border p-6 text-center text-gray-500">
                                        Belum ada data di unit ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    <a href="{{ route('dashboard') }}" class="text-red-600 font-bold hover:underline">&larr; Kembali ke Dashboard</a>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL BAYAR ANGSURAN -->
    <div id="modal-bayar" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white p-6 rounded-2xl shadow-xl w-96">
            <h3 class="text-xl font-bold mb-4 text-gray-800">Bayar Angsuran</h3>
            <form id="form-bayar" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nominal Pembayaran (Rp)</label>
                    <input type="number" name="nominal_bayar" id="input-nominal" class="w-full border p-2 rounded-lg" required>
                    <p class="text-xs text-gray-500 mt-1">Sisa saat ini: <span id="sisa-teks" class="font-bold text-red-600"></span></p>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="tutupModal()" class="bg-gray-300 px-4 py-2 rounded-lg font-bold">Batal</button>
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-green-700">Konfirmasi</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function bukaModalBayar(id, sisa) {
            document.getElementById('modal-bayar').style.display = 'flex';
            document.getElementById('input-nominal').value = sisa;
            document.getElementById('sisa-teks').innerText = 'Rp ' + sisa.toLocaleString();
            // Ubah action form agar mengarah ke ID yang tepat
            document.getElementById('form-bayar').action = `/u/simpanpinjam/simpanpinjam/${id}/bayar`;
        }

        function tutupModal() {
            document.getElementById('modal-bayar').style.display = 'none';
        }
    </script>
</x-app-layout>