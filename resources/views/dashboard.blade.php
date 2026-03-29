@extends('layouts.admin')

@section('title', 'Beranda')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h2 class="text-2xl font-bold mb-4">Selamat Datang di Panel Admin</h2>
    <p class="text-gray-600 mb-6">Halo Administrator! Berikut ringkasan data hari ini.</p>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-blue-100 p-4 rounded-lg">
            <h3 class="font-bold text-blue-800">Total Pengguna</h3>
            <p class="text-2xl font-bold text-blue-600">1.234</p>
            <p class="text-sm text-blue-600">+12% dari bulan lalu</p>
        </div>
        <div class="bg-green-100 p-4 rounded-lg">
            <h3 class="font-bold text-green-800">Total Produk</h3>
            <p class="text-2xl font-bold text-green-600">567</p>
            <p class="text-sm text-green-600">+5 produk baru</p>
        </div>
        <div class="bg-yellow-100 p-4 rounded-lg">
            <h3 class="font-bold text-yellow-800">Pendapatan</h3>
            <p class="text-2xl font-bold text-yellow-600">Rp 12.345.000</p>
            <p class="text-sm text-yellow-600">+23% pertumbuhan</p>
        </div>
    </div>
</div>
@endsection