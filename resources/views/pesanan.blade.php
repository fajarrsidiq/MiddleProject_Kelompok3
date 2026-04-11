@extends('layouts.admin')

@section('title', 'Pesanan')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Manajemen Pesanan</h2>
        <div class="flex gap-2">
            <select class="px-3 py-2 border rounded-lg bg-white">
                <option>Semua Status</option>
                <option>Menunggu</option>
                <option>Diproses</option>
                <option>Dikirim</option>
                <option>Selesai</option>
            </select>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-100 border-b-2 border-gray-200">
                    <th class="p-3 text-gray-700">No</th>
                    <th class="p-3 text-gray-700">No. Pesanan</th>
                    <th class="p-3 text-gray-700">Pelanggan</th>
                    <th class="p-3 text-gray-700">Tanggal</th>
                    <th class="p-3 text-gray-700">Total</th>
                    <th class="p-3 text-gray-700">Status</th>
                    <th class="p-3 text-gray-700 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="p-3">1</td>
                    <td class="p-3 font-medium">#INV-2024001</td>
                    <td class="p-3">Budi Santoso</td>
                    <td class="p-3">15/03/2026</td>
                    <td class="p-3 text-green-600 font-medium">Rp 2.500.000</td>
                    <td class="p-3">
                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-sm">Menunggu</span>
                    </td>
                    <td class="p-3 text-center">
                        <button class="text-blue-600 hover:text-blue-800 mr-2">Detail</button>
                        <button class="text-green-600 hover:text-green-800">Proses</button>
                    </td>
                </tr>
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="p-3">2</td>
                    <td class="p-3 font-medium">#INV-2024002</td>
                    <td class="p-3">Siti Rahayu</td>
                    <td class="p-3">14/03/2026</td>
                    <td class="p-3 text-green-600 font-medium">Rp 750.000</td>
                    <td class="p-3">
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm">Diproses</span>
                    </td>
                    <td class="p-3 text-center">
                        <button class="text-blue-600 hover:text-blue-800 mr-2">Detail</button>
                        <button class="text-green-600 hover:text-green-800">Kirim</button>
                    </td>
                </tr>
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="p-3">3</td>
                    <td class="p-3 font-medium">#INV-2024003</td>
                    <td class="p-3">Ahmad Wijaya</td>
                    <td class="p-3">13/03/2026</td>
                    <td class="p-3 text-green-600 font-medium">Rp 5.200.000</td>
                    <td class="p-3">
                        <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-sm">Dikirim</span>
                    </td>
                    <td class="p-3 text-center">
                        <button class="text-blue-600 hover:text-blue-800 mr-2">Detail</button>
                        <button class="text-green-600 hover:text-green-800">Selesai</button>
                    </td>
                </tr>
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="p-3">4</td>
                    <td class="p-3 font-medium">#INV-2024004</td>
                    <td class="p-3">Dewi Kartika</td>
                    <td class="p-3">12/03/2026</td>
                    <td class="p-3 text-green-600 font-medium">Rp 1.800.000</td>
                    <td class="p-3">
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Selesai</span>
                    </td>
                    <td class="p-3 text-center">
                        <button class="text-blue-600 hover:text-blue-800 mr-2">Detail</button>
                        <button class="text-gray-400 cursor-not-allowed">Selesai</button>
                    </td>
                </tr>
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="p-3">5</td>
                    <td class="p-3 font-medium">#INV-2024005</td>
                    <td class="p-3">Rizki Fadillah</td>
                    <td class="p-3">11/03/2026</td>
                    <td class="p-3 text-green-600 font-medium">Rp 3.200.000</td>
                    <td class="p-3">
                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-sm">Menunggu</span>
                    </td>
                    <td class="p-3 text-center">
                        <button class="text-blue-600 hover:text-blue-800 mr-2">Detail</button>
                        <button class="text-green-600 hover:text-green-800">Proses</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="flex justify-between items-center mt-6">
        <p class="text-sm text-gray-600">Menampilkan 1-5 dari 8 pesanan</p>
        <div class="flex gap-2">
            <button class="px-3 py-1 border rounded hover:bg-gray-100">«</button>
            <button class="px-3 py-1 bg-blue-600 text-white rounded">1</button>
            <button class="px-3 py-1 border rounded hover:bg-gray-100">2</button>
            <button class="px-3 py-1 border rounded hover:bg-gray-100">»</button>
        </div>
    </div>
</div>
@endsection