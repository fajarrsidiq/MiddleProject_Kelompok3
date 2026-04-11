@extends('layouts.admin')

@section('title', 'Produk')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Manajemen Produk</h2>
        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            + Tambah Produk
        </button>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-100 border-b-2 border-gray-200">
                    <th class="p-3 text-gray-700">No</th>
                    <th class="p-3 text-gray-700">Nama Produk</th>
                    <th class="p-3 text-gray-700">Kategori</th>
                    <th class="p-3 text-gray-700">Harga</th>
                    <th class="p-3 text-gray-700">Stok</th>
                    <th class="p-3 text-gray-700 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="p-3">1</td>
                    <td class="p-3 font-medium">Laptop ASUS ROG</td>
                    <td class="p-3">Elektronik</td>
                    <td class="p-3 text-green-600 font-medium">Rp 15.000.000</td>
                    <td class="p-3"><span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Tersedia</span></td>
                    <td class="p-3 text-center">
                        <button class="text-blue-600 hover:text-blue-800 mr-2">Edit</button>
                        <button class="text-red-600 hover:text-red-800">Hapus</button>
                    </td>
                </tr>
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="p-3">2</td>
                    <td class="p-3 font-medium">Mouse Logitech MX</td>
                    <td class="p-3">Aksesoris</td>
                    <td class="p-3 text-green-600 font-medium">Rp 750.000</td>
                    <td class="p-3"><span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Tersedia</span></td>
                    <td class="p-3 text-center">
                        <button class="text-blue-600 hover:text-blue-800 mr-2">Edit</button>
                        <button class="text-red-600 hover:text-red-800">Hapus</button>
                    </td>
                </tr>
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="p-3">3</td>
                    <td class="p-3 font-medium">Keyboard Mechanical</td>
                    <td class="p-3">Aksesoris</td>
                    <td class="p-3 text-green-600 font-medium">Rp 1.200.000</td>
                    <td class="p-3"><span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-sm">Stok Habis</span></td>
                    <td class="p-3 text-center">
                        <button class="text-blue-600 hover:text-blue-800 mr-2">Edit</button>
                        <button class="text-red-600 hover:text-red-800">Hapus</button>
                    </td>
                </tr>
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="p-3">4</td>
                    <td class="p-3 font-medium">Monitor Samsung 24"</td>
                    <td class="p-3">Elektronik</td>
                    <td class="p-3 text-green-600 font-medium">Rp 2.500.000</td>
                    <td class="p-3"><span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Tersedia</span></td>
                    <td class="p-3 text-center">
                        <button class="text-blue-600 hover:text-blue-800 mr-2">Edit</button>
                        <button class="text-red-600 hover:text-red-800">Hapus</button>
                    </td>
                </tr>
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="p-3">5</td>
                    <td class="p-3 font-medium">Headphone Sony WH</td>
                    <td class="p-3">Audio</td>
                    <td class="p-3 text-green-600 font-medium">Rp 3.200.000</td>
                    <td class="p-3"><span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Tersedia</span></td>
                    <td class="p-3 text-center">
                        <button class="text-blue-600 hover:text-blue-800 mr-2">Edit</button>
                        <button class="text-red-600 hover:text-red-800">Hapus</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="flex justify-between items-center mt-6">
        <p class="text-sm text-gray-600">Menampilkan 1-5 dari 12 produk</p>
        <div class="flex gap-2">
            <button class="px-3 py-1 border rounded hover:bg-gray-100">«</button>
            <button class="px-3 py-1 bg-blue-600 text-white rounded">1</button>
            <button class="px-3 py-1 border rounded hover:bg-gray-100">2</button>
            <button class="px-3 py-1 border rounded hover:bg-gray-100">3</button>
            <button class="px-3 py-1 border rounded hover:bg-gray-100">»</button>
        </div>
    </div>
</div>
@endsection