<nav class="space-y-6">
    <!-- Group: Menu Utama -->
    <div>
        <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">
            Menu Utama
        </p>
        <div class="mt-2 space-y-1">
            <a href="{{ route('dashboard') }}" 
               class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard') ? 'bg-[#2563EB] text-white shadow-lg shadow-[#2563EB]/20' : 'text-gray-600 hover:bg-[#2563EB]/10 hover:text-[#2563EB]' }}">
                <i class="fa-solid fa-gauge-high mr-3 w-5 text-center flex-shrink-0 transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-gray-400 group-hover:text-[#2563EB]' }}"></i>
                <span>Dashboard</span>
            </a>
        </div>
    </div>

    <!-- Group: Manajemen -->
    <div>
        <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">
            Manajemen
        </p>
        <div class="mt-2 space-y-1">
            <!-- Daftar Produk -->
            <a href="{{ route('produk') }}" 
               class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('produk') ? 'bg-[#2563EB] text-white shadow-lg shadow-[#2563EB]/20' : 'text-gray-600 hover:bg-[#2563EB]/10 hover:text-[#2563EB]' }}">
                <i class="fa-solid fa-boxes-stacked mr-3 w-5 text-center flex-shrink-0 transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('produk') ? 'text-white' : 'text-gray-400 group-hover:text-[#2563EB]' }}"></i>
                <span>Daftar Produk</span>
            </a>

            <!-- Daftar Kategori -->
            <a href="{{ route('kategori') }}"
               class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('kategori') ? 'bg-[#2563EB] text-white shadow-lg shadow-[#2563EB]/20' : 'text-gray-600 hover:bg-[#2563EB]/10 hover:text-[#2563EB]' }}">
                <i class="fa-solid fa-tags mr-3 w-5 text-center flex-shrink-0 transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('kategori') ? 'text-white' : 'text-gray-400 group-hover:text-[#2563EB]' }}"></i>
                <span>Daftar Kategori</span>
            </a>

            <!-- Daftar Supplier -->
            <a href="{{ route('supplier') }}"
               class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('supplier') ? 'bg-[#2563EB] text-white shadow-lg shadow-[#2563EB]/20' : 'text-gray-600 hover:bg-[#2563EB]/10 hover:text-[#2563EB]' }}">
                <i class="fa-solid fa-truck mr-3 w-5 text-center flex-shrink-0 transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('supplier') ? 'text-white' : 'text-gray-400 group-hover:text-[#2563EB]' }}"></i>
                <span>Daftar Supplier</span>
            </a>

            <!-- Daftar Pembelian -->
            <a href="{{ route('pembelian') }}"
               class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('pembelian') ? 'bg-[#2563EB] text-white shadow-lg shadow-[#2563EB]/20' : 'text-gray-600 hover:bg-[#2563EB]/10 hover:text-[#2563EB]' }}">
                <i class="fa-solid fa-cart-plus mr-3 w-5 text-center flex-shrink-0 transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('pembelian') ? 'text-white' : 'text-gray-400 group-hover:text-[#2563EB]' }}"></i>
                <span>Pembelian</span>
            </a>

            <!-- Pengguna -->
            <a href="#" 
               class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 group text-gray-600 hover:bg-[#2563EB]/10 hover:text-[#2563EB]">
                <i class="fa-solid fa-users mr-3 w-5 text-center flex-shrink-0 transition-transform duration-200 group-hover:scale-110 text-gray-400 group-hover:text-[#2563EB]"></i>
                <span>Pengguna</span>
            </a>

            <!-- Laporan -->
            <a href="#" 
               class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 group text-gray-600 hover:bg-[#2563EB]/10 hover:text-[#2563EB]">
                <i class="fa-solid fa-chart-simple mr-3 w-5 text-center flex-shrink-0 transition-transform duration-200 group-hover:scale-110 text-gray-400 group-hover:text-[#2563EB]"></i>
                <span>Laporan</span>
            </a>
        </div>
    </div>

    <!-- Group: Pengaturan & Akun -->
    <div>
        <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">
            Pengaturan & Akun
        </p>
        <div class="mt-2 space-y-1">
            <!-- Profil -->
            <a href="{{ route('profile.show') }}" 
               class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('profile.show') ? 'bg-[#2563EB] text-white shadow-lg shadow-[#2563EB]/20' : 'text-gray-600 hover:bg-[#2563EB]/10 hover:text-[#2563EB]' }}">
                <i class="fa-solid fa-user mr-3 w-5 text-center flex-shrink-0 transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('profile.show') ? 'text-white' : 'text-gray-400 group-hover:text-[#2563EB]' }}"></i>
                <span>Profil Saya</span>
            </a>

            <!-- Pengaturan -->
            <a href="#" 
               class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 group text-gray-600 hover:bg-[#2563EB]/10 hover:text-[#2563EB]">
                <i class="fa-solid fa-gear mr-3 w-5 text-center flex-shrink-0 transition-transform duration-200 group-hover:scale-110 text-gray-400 group-hover:text-[#2563EB]"></i>
                <span>Pengaturan</span>
            </a>

            <!-- Keluar (Logout) -->
            <form method="POST" action="{{ route('logout') }}" x-data>
                @csrf
                <button type="submit" @click.prevent="$root.submit();"
                   class="w-full flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 group text-rose-500 hover:bg-rose-50 hover:text-rose-600">
                    <i class="fa-solid fa-right-from-bracket mr-3 w-5 text-center flex-shrink-0 transition-transform duration-200 group-hover:translate-x-0.5 text-rose-400 group-hover:text-rose-500"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>
</nav>