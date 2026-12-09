<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">Kelola Petugas</h2></x-slot>
<div class="p-6 max-w-6xl mx-auto">
@if(session('ok'))<p class="text-green-700">{{ session('ok') }}</p>@endif
@if($errors->any())<p class="text-red-600">{{ $errors->first() }}</p>@endif
@php $units=array_keys(config('kopdes.units')); @endphp
<h3 class="font-semibold mt-2">Tambah petugas</h3>
<form method="POST" action="{{ route('users.store') }}" class="flex flex-wrap gap-2 my-2">@csrf
 <input name="name" placeholder="Nama" class="border rounded p-2"><input name="email" placeholder="Email" class="border rounded p-2">
 <select name="unit" class="border rounded p-2">@foreach($units as $u)<option>{{ $u }}</option>@endforeach</select>
 <input name="password" type="password" placeholder="Password" class="border rounded p-2"><button class="bg-red-600 text-white px-4 rounded">Tambah</button></form>
<h3 class="font-semibold mt-6">Daftar petugas</h3>
@foreach($users as $u)
 <div class="flex flex-wrap gap-2 my-2">
 <form method="POST" action="{{ route('users.update',$u) }}" class="flex flex-wrap gap-2">@csrf @method('PUT')
  <input name="name" value="{{ $u->name }}" class="border rounded p-2"><input name="email" value="{{ $u->email }}" class="border rounded p-2">
  <select name="unit" class="border rounded p-2">@foreach($units as $x)<option @selected($u->unit==$x)>{{ $x }}</option>@endforeach</select>
  <input name="password" type="password" placeholder="(kosongkan jika tidak diubah)" class="border rounded p-2"><button class="bg-blue-600 text-white px-3 rounded">Simpan</button></form>
 <form method="POST" action="{{ route('users.destroy',$u) }}" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="bg-gray-600 text-white px-3 py-2 rounded">Hapus</button></form></div>
@endforeach
</div></x-app-layout>
