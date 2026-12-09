<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Data {{ ucfirst($t) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-t-4 border-red-600">
                
                <form action="{{ route('crud.update', ['unit' => $unit, 't' => $t, 'id' => $data->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    @foreach($fields as $fieldName => $type)
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2 capitalize">
                                {{ str_replace('_', ' ', $fieldName) }}
                            </label>

                            @if($type === 'img')
                                @if($data->$fieldName)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $data->$fieldName) }}" class="w-20 h-20 object-cover rounded">
                                        <p class="text-xs text-gray-500">Biarkan kosong jika tidak ingin mengubah gambar.</p>
                                    </div>
                                @endif
                                <input type="file" name="{{ $fieldName }}" accept="image/*" class="w-full border-gray-300 rounded-md shadow-sm p-2 border">
                            @elseif($type === 'date')
                                <input type="date" name="{{ $fieldName }}" value="{{ $data->$fieldName }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                            @elseif($type === 'i' || $type === 'd')
                                <input type="number" step="any" name="{{ $fieldName }}" value="{{ $data->$fieldName }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                            @elseif($type === 't')
                                <textarea name="{{ $fieldName }}" rows="3" class="w-full border-gray-300 rounded-md shadow-sm" required>{{ $data->$fieldName }}</textarea>
                            @else
                                <input type="text" name="{{ $fieldName }}" value="{{ $data->$fieldName }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                            @endif
                        </div>
                    @endforeach
                    
                    <div class="flex items-center gap-4 mt-6">
                        <button type="submit" style="background-color: #b91c1c; color: #ffffff;" class="px-6 py-2 rounded-xl font-bold shadow-md hover:opacity-90 transition inline-block">
                            Update Data
                        </button>
                        <a href="{{ route('crud.index', ['unit' => $unit, 't' => $t]) }}" class="text-gray-600 font-semibold hover:underline">Batal</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>