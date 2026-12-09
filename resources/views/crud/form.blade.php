<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Data {{ ucfirst($t) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-t-4 border-red-600">
                
                               <!-- TAMBAHKAN enctype="multipart/form-data" -->
                <form action="{{ route('crud.store', ['unit' => $unit, 't' => $t]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    @foreach($fields as $fieldName => $type)
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2 capitalize">
                                {{ str_replace('_', ' ', $fieldName) }}
                            </label>

                            <!-- JIKA TIPE DATA ADALAH GAMBAR -->
                            @if($type === 'img')
                                <input type="file" name="{{ $fieldName }}" accept="image/*" class="w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 focus:ring-red-500 p-2 border" required>
                            @elseif($type === 'date')
                                <input type="date" name="{{ $fieldName }}" class="w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 focus:ring-red-500" required>
                            @elseif($type === 'i' || $type === 'd')
                                <input type="number" step="any" name="{{ $fieldName }}" class="w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 focus:ring-red-500" required>
                            @elseif($type === 't')
                                <textarea name="{{ $fieldName }}" rows="3" class="w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 focus:ring-red-500" required></textarea>
                            @else
                                <input type="text" name="{{ $fieldName }}" class="w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 focus:ring-red-500" required>
                            @endif
                        </div>
                    @endforeach
                    
                    <!-- ... sisa tombol simpan ... -->
                    
                    <button type="submit" style="background-color: #b91c1c; color: #ffffff;" class="px-6 py-2 rounded-xl font-bold shadow-md hover:opacity-90 transition inline-block">
                      Simpan Data
                        </button>
                        
                        <a href="{{ route('crud.index', ['unit' => $unit, 't' => $t]) }}" class="text-gray-600 font-semibold hover:underline">Batal</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>