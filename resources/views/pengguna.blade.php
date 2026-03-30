@extends('layouts.admin')

@section('title', 'Pengguna')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Manajemen Pengguna</h2>
        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            + Tambah Pengguna
        </button>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-100 border-b-2 border-gray-200">
                    <th class="p-3 text-gray-700">No</th>
                    <th class="p-3 text-gray-700">Nama Lengkap</th>
                    <th class="p-3 text-gray-700">Email</th>
                    <th class="p-3 text-gray-700">Role</th>
                    <th class="p-3 text-gray-700">Status</th>
                    <th class="p-3 text-gray-700 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="p-3">1</td>
                    <td class="p-3 font-medium">Budi Santoso</td>
                    <td class="p-3">budi.santoso@email.com</td>
                    <td class="p-3"><span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm">Admin</span></td>
                    <td class="p-3"><span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Aktif</span></td>
                    <td class="p-3 text-center">
                        <button class="text-blue-600 hover:text-blue-800 mr-2">Edit</button>
                        <button class="text-red-600 hover:text-red-800">Hapus</button>
                    </td>
                </tr>
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="p-3">2</td>
                    <td class="p-3 font-medium">Siti Rahayu</td>
                    <td class="p-3">siti.rahayu@email.com</td>
                    <td class="p-3"><span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-sm">Staff</span></td>
                    <td class="p-3"><span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Aktif</span></td>
                    <td class="p-3 text-center">
                        <button class="text-blue-600 hover:text-blue-800 mr-2">Edit</button>
                        <button class="text-red-600 hover:text-red-800">Hapus</button>
                    </td>
                </tr>
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="p-3">3</td>
                    <td class="p-3 font-medium">Ahmad Wijaya</td>
                    <td class="p-3">ahmad.wijaya@email.com</td>
                    <td class="p-3"><span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-sm">Staff</span></td>
                    <td class="p-3"><span class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm">Nonaktif</span></td>
                    <td class="p-3 text-center">
                        <button class="text-blue-600 hover:text-blue-800 mr-2">Edit</button>
                        <button class="text-red-600 hover:text-red-800">Hapus</button>
                    </td>
                </tr>
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="p-3">4</td>
                    <td class="p-3 font-medium">Dewi Kartika</td>
                    <td class="p-3">dewi.kartika@email.com</td>
                    <td class="p-3"><span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm">Admin</span></td>
                    <td class="p-3"><span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Aktif</span></td>
                    <td class="p-3 text-center">
                        <button class="text-blue-600 hover:text-blue-800 mr-2">Edit</button>
                        <button class="text-red-600 hover:text-red-800">Hapus</button>
                    </td>
                </tr>
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="p-3">5</td>
                    <td class="p-3 font-medium">Rizki Fadillah</td>
                    <td class="p-3">rizki.fadillah@email.com</td>
                    <td class="p-3"><span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-sm">Staff</span></td>
                    <td class="p-3"><span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Aktif</span></td>
                    <td class="p-3 text-center">
                        <button class="text-blue-600 hover:text-blue-800 mr-2">Edit</button>
                        <button class="text-red-600 hover:text-red-800">Hapus</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination Sederhana -->
    <div class="flex justify-between items-center mt-6">
        <p class="text-sm text-gray-600">Menampilkan 1-5 dari 10 data</p>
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