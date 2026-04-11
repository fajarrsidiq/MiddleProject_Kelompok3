@extends('layouts.admin')

@section('title', 'Pengaturan')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Pengaturan Sistem</h2>
    
    <div class="space-y-6">
        <!-- Pengaturan Umum -->
        <div class="border-b border-gray-200 pb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Pengaturan Umum</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 mb-2">Nama Aplikasi</label>
                    <input type="text" value="Panel Admin" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Email Admin</label>
                    <input type="email" value="admin@panel.com" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
                </div>
            </div>
        </div>

        <!-- Pengaturan Notifikasi -->
        <div class="border-b border-gray-200 pb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Notifikasi</h3>
            <div class="space-y-3">
                <label class="flex items-center gap-3">
                    <input type="checkbox" checked class="w-4 h-4 text-blue-600">
                    <span class="text-gray-700">Email notifikasi untuk pesanan baru</span>
                </label>
                <label class="flex items-center gap-3">
                    <input type="checkbox" class="w-4 h-4 text-blue-600">
                    <span class="text-gray-700">Notifikasi stok produk menipis</span>
                </label>
                <label class="flex items-center gap-3">
                    <input type="checkbox" checked class="w-4 h-4 text-blue-600">
                    <span class="text-gray-700">Laporan mingguan ke email admin</span>
                </label>
            </div>
        </div>

        <!-- Pengaturan Tampilan -->
        <div class="border-b border-gray-200 pb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Tampilan</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 mb-2">Tema</label>
                    <select class="w-full px-3 py-2 border rounded-lg bg-white">
                        <option>Terang (Light)</option>
                        <option>Gelap (Dark)</option>
                        <option>Sistem</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Jumlah data per halaman</label>
                    <select class="w-full px-3 py-2 border rounded-lg bg-white">
                        <option>10</option>
                        <option>25</option>
                        <option>50</option>
                        <option>100</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Pengaturan Keamanan -->
        <div class="border-b border-gray-200 pb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Keamanan</h3>
            <div class="space-y-3">
                <button class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                    Ganti Password
                </button>
                <div class="mt-3">
                    <label class="flex items-center gap-3">
                        <input type="checkbox" class="w-4 h-4 text-blue-600">
                        <span class="text-gray-700">Two-Factor Authentication (2FA)</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Backup Data -->
        <div class="pb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Backup Data</h3>
            <div class="flex gap-3">
                <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    Backup Sekarang
                </button>
                <button class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                    Restore Data
                </button>
            </div>
            <p class="text-sm text-gray-500 mt-3">Terakhir backup: 29 Maret 2026, 10:30 WIB</p>
        </div>
    </div>

    <!-- Tombol Simpan -->
    <div class="mt-6 pt-4 border-t border-gray-200 flex justify-end">
        <button class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
            Simpan Pengaturan
        </button>
    </div>
</div>
@endsection