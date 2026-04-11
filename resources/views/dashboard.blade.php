@extends('layouts.admin')

@section('title', 'Beranda')

@section('content')
<div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl shadow-md p-6">
    
    <div class="mb-6">
        <h2 class="text-3xl font-bold text-gray-800 tracking-tight">
            Dashboard Admin
        </h2>
        <p class="text-gray-500 mt-1">
            Ringkasan performa sistem hari ini 🚀
        </p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Users -->
        <div class="relative bg-white p-5 rounded-2xl shadow-sm hover:shadow-md transition duration-300 border">
            <div class="absolute top-4 right-4 text-blue-400 text-xl">👤</div>
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Pengguna</h3>
            <p class="text-3xl font-bold text-gray-800 mt-2">1.234</p>
            <p class="text-sm text-green-500 mt-1">▲ +12% meningkat</p>
        </div>

        <!-- Products -->
        <div class="relative bg-white p-5 rounded-2xl shadow-sm hover:shadow-md transition duration-300 border">
            <div class="absolute top-4 right-4 text-green-400 text-xl">📦</div>
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Produk</h3>
            <p class="text-3xl font-bold text-gray-800 mt-2">567</p>
            <p class="text-sm text-green-500 mt-1">▲ +5 produk baru</p>
        </div>

        <!-- Revenue -->
        <div class="relative bg-white p-5 rounded-2xl shadow-sm hover:shadow-md transition duration-300 border">
            <div class="absolute top-4 right-4 text-amber-400 text-xl">💰</div>
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Pendapatan</h3>
            <p class="text-3xl font-bold text-gray-800 mt-2">Rp 12.345.000</p>
            <p class="text-sm text-green-500 mt-1">▲ +23% pertumbuhan</p>
        </div>

    </div>

</div>
@endsection