<aside class="w-64 bg-white shadow-md min-h-screen">
    <nav class="py-4 px-3">
        <a href="/" class="block px-6 py-3 rounded-lg hover:bg-blue-50 {{ request()->is('/') ? 'bg-blue-100 text-blue-800 font-medium' : 'text-gray-700' }}">
            Beranda
        </a>
        <a href="/pengguna" class="block px-6 py-3 rounded-lg hover:bg-blue-50 {{ request()->is('pengguna') ? 'bg-blue-100 text-blue-800 font-medium' : 'text-gray-700' }}">
            Pengguna
        </a>
        <a href="/produk" class="block px-6 py-3 rounded-lg hover:bg-blue-50 {{ request()->is('produk') ? 'bg-blue-100 text-blue-800 font-medium' : 'text-gray-700' }}">
            Produk
        </a>
        <a href="/pesanan" class="block px-6 py-3 rounded-lg hover:bg-blue-50 {{ request()->is('pesanan') ? 'bg-blue-100 text-blue-800 font-medium' : 'text-gray-700' }}">
            Pesanan
        </a>
        <a href="/pengaturan" class="block px-6 py-3 rounded-lg hover:bg-blue-50 {{ request()->is('pengaturan') ? 'bg-blue-100 text-blue-800 font-medium' : 'text-gray-700' }}">
            Pengaturan
        </a>
    </nav>
</aside>