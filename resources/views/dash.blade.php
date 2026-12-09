<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">Dashboard — {{ auth()->user()->name }} ({{ auth()->user()->role }})</h2></x-slot>
<div class="p-6 max-w-6xl mx-auto grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
@foreach(config('kopdes.units') as $k=>$u)
  @if(auth()->user()->role==='admin' || auth()->user()->unit===$k)
  <a href="{{ route('crud.index',[$k,array_key_first($u['tables'])]) }}" class="bg-white p-6 rounded-xl shadow hover:shadow-lg text-center">
    <div class="text-4xl">{{ $u['emoji'] }}</div><div class="font-semibold mt-2">{{ $u['label'] }}</div></a>
  @endif
@endforeach
@if(auth()->user()->role==='admin')<a href="{{ route('users.index') }}" class="bg-yellow-100 p-6 rounded-xl shadow text-center"><div class="text-4xl">👥</div><div class="font-semibold mt-2">Kelola Petugas</div></a>@endif
</div></x-app-layout>
