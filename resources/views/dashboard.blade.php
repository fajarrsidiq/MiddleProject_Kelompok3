@extends('layouts.admin')

@section('title', 'Beranda')

@section('content')
<div class="bg-gray-50 rounded-xl shadow-sm p-6">
    <h2 class="text-2xl font-semibold text-gray-800 mb-2">Selamat Datang di Panel Admin</h2>
    <p class="text-gray-500 mb-6">Halo Administrator!! Berikut ringkasan data hari ini.</p>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <div class="bg-blue-50 p-5 rounded-xl border border-blue-100">
            <h3 class="font-medium text-blue-700">Total Pengguna</h3>
            <p class="text-2xl font-semibold text-blue-600">1.234</p>
            <p class="text-sm text-blue-400">+12% dari bulan lalu</p>
        </div>

        <div class="bg-green-50 p-5 rounded-xl border border-green-100">
            <h3 class="font-medium text-green-700">Total Produk</h3>
            <p class="text-2xl font-semibold text-green-600">567</p>
            <p class="text-sm text-green-400">+5 produk baru</p>
        </div>

        <div class="bg-amber-50 p-5 rounded-xl border border-amber-100">
            <h3 class="font-medium text-amber-700">Pendapatan</h3>
            <p class="text-2xl font-semibold text-amber-600">Rp 12.345.000</p>
            <p class="text-sm text-amber-400">+23% pertumbuhan</p>
        </div>

    </div>
</div>
@endsection