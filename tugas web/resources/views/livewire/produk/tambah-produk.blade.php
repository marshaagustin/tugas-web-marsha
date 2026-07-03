<div class="py-6 px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto">
    <!-- Header -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Tambah Produk</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola dan tambahkan produk baru ke dalam inventaris toko Anda.</p>
        </div>
        <div class="text-sm text-slate-500">
            <span class="hover:text-slate-700">Produk</span>
            <span class="mx-2">/</span>
            <span class="text-slate-800 font-medium">Tambah</span>
        </div>
    </div>

    <!-- Alert Success -->
    @if (session()->has('success'))
        <div x-data="{ show: true }" x-show="show" x-transition.out.opacity.duration.1500ms
             class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-r-xl flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3">
                <div class="p-1 bg-emerald-500 rounded-full text-white">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-emerald-800">{{ session('success') }}</p>
                </div>
            </div>
            <button @click="show = false" type="button" class="text-emerald-500 hover:text-emerald-700 focus:outline-none">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    <!-- Form Card -->
    <form wire:submit="save" class="bg-white rounded-2xl shadow-xl shadow-slate-100 border border-slate-100 overflow-hidden">
        <div class="p-6 sm:p-8 space-y-6">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <!-- Column 1: Info Dasar -->
                <div class="space-y-6">
                    <h3 class="text-lg font-semibold text-slate-700 border-b border-slate-100 pb-2">Informasi Produk</h3>
                    
                    <!-- Kode Produk -->
                    <div>
                        <label for="kode_produk" class="block text-sm font-medium text-slate-600 mb-1.5">Kode Produk</label>
                        <div class="flex gap-2">
                            <div class="relative flex-1">
                                <input type="text" id="kode_produk" wire:model="kode_produk"
                                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm @error('kode_produk') border-rose-300 focus:ring-rose-500/20 focus:border-rose-500 @enderror">
                                @error('kode_produk')
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-rose-500">
                                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                @enderror
                            </div>
                            <button type="button" wire:click="generateKode"
                                    class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl text-sm transition-all duration-200 flex items-center gap-2">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12c0-1.232-.046-2.453-.138-3.662a4.006 4.006 0 00-3.7-3.7 48.656 48.656 0 00-7.324 0 4.006 4.006 0 00-3.7 3.7c-.017.22-.032.441-.046.662M19.5 12l3-3m-3 3l-3-3m-12 3c0 1.232.046 2.453.138 3.662a4.006 4.006 0 003.7 3.7 48.656 48.656 0 007.324 0 4.006 4.006 0 003.7-3.7c.017-.22.032-.441.046-.662M4.5 12l3 3m-3-3l-3 3" />
                                </svg>
                                Acak
                            </button>
                        </div>
                        @error('kode_produk') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                    </div>

                    <!-- Nama Produk -->
                    <div>
                        <label for="nama" class="block text-sm font-medium text-slate-600 mb-1.5">Nama Produk</label>
                        <div class="relative">
                            <input type="text" id="nama" wire:model="nama" placeholder="Masukkan nama produk..."
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm @error('nama') border-rose-300 focus:ring-rose-500/20 focus:border-rose-500 @enderror">
                            @error('nama')
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-rose-500">
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            @enderror
                        </div>
                        @error('nama') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label for="kategori_id" class="block text-sm font-medium text-slate-600 mb-1.5">Kategori</label>
                        <select id="kategori_id" wire:model="kategori_id"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm @error('kategori_id') border-rose-300 focus:ring-rose-500/20 focus:border-rose-500 @enderror">
                            <option value="">Pilih Kategori...</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->nama_kategori }}</option>
                            @endforeach
                        </select>
                        @error('kategori_id') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                    </div>

                    <!-- Merk -->
                    <div>
                        <label for="merk" class="block text-sm font-medium text-slate-600 mb-1.5">Merk / Brand (Opsional)</label>
                        <input type="text" id="merk" wire:model="merk" placeholder="Masukkan merk produk..."
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm">
                        @error('merk') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                    </div>

                </div>

                <!-- Column 2: Harga & Stok -->
                <div class="space-y-6">
                    <h3 class="text-lg font-semibold text-slate-700 border-b border-slate-100 pb-2">Harga & Stok</h3>
                    
                    <!-- Harga Beli -->
                    <div>
                        <label for="harga_beli" class="block text-sm font-medium text-slate-600 mb-1.5">Harga Beli (IDR)</label>
                        <div class="relative rounded-xl shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-slate-400 text-sm">Rp</span>
                            </div>
                            <input type="number" id="harga_beli" wire:model.live="harga_beli" placeholder="0"
                                   class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm @error('harga_beli') border-rose-300 focus:ring-rose-500/20 focus:border-rose-500 @enderror">
                        </div>
                        @error('harga_beli') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                    </div>

                    <!-- Harga Jual -->
                    <div>
                        <label for="harga_jual" class="block text-sm font-medium text-slate-600 mb-1.5">Harga Jual (IDR)</label>
                        <div class="relative rounded-xl shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-slate-400 text-sm">Rp</span>
                            </div>
                            <input type="number" id="harga_jual" wire:model.live="harga_jual" placeholder="0"
                                   class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm @error('harga_jual') border-rose-300 focus:ring-rose-500/20 focus:border-rose-500 @enderror">
                        </div>
                        @error('harga_jual') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                    </div>

                    <!-- Diskon & Stok -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="diskon" class="block text-sm font-medium text-slate-600 mb-1.5">Diskon (%)</label>
                            <div class="relative rounded-xl shadow-sm">
                                <input type="number" id="diskon" wire:model.live="diskon" min="0" max="100" placeholder="0"
                                       class="w-full pr-8 px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm @error('diskon') border-rose-300 focus:ring-rose-500/20 focus:border-rose-500 @enderror">
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <span class="text-slate-400 text-sm">%</span>
                                </div>
                            </div>
                            @error('diskon') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="stok" class="block text-sm font-medium text-slate-600 mb-1.5">Stok</label>
                            <input type="number" id="stok" wire:model="stok" min="0" placeholder="0"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm @error('stok') border-rose-300 focus:ring-rose-500/20 focus:border-rose-500 @enderror">
                            @error('stok') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Dynamic Profit & Discount Info Widget -->
                    @if(is_numeric($harga_beli) && is_numeric($harga_jual))
                        <div class="p-4 bg-slate-50 border border-slate-100 rounded-xl space-y-2.5 text-xs text-slate-600 transition-all duration-300">
                            <h4 class="font-semibold text-slate-700">Analisis Margin & Harga</h4>
                            <div class="flex justify-between items-center">
                                <span>Margin Keuntungan Kotor:</span>
                                @php
                                    $profit = $harga_jual - $harga_beli;
                                    $percent = $harga_beli > 0 ? ($profit / $harga_beli) * 100 : 0;
                                @endphp
                                <span class="font-bold {{ $profit >= 0 ? 'text-indigo-600' : 'text-rose-600' }}">
                                    Rp {{ number_format($profit, 0, ',', '.') }} ({{ number_format($percent, 1, ',', '.') }}%)
                                </span>
                            </div>
                            
                            @if(is_numeric($diskon) && $diskon > 0)
                                <div class="flex justify-between items-center border-t border-slate-200/50 pt-2">
                                    <span>Harga Setelah Diskon ({{ $diskon }}%):</span>
                                    @php
                                        $finalPrice = $harga_jual - ($harga_jual * $diskon / 100);
                                    @endphp
                                    <span class="font-bold text-emerald-600">
                                        Rp {{ number_format($finalPrice, 0, ',', '.') }}
                                    </span>
                                </div>
                            @endif
                        </div>
                    @endif

                </div>

            </div>

        </div>

        <!-- Actions Panel -->
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-3">
            <button type="reset" class="px-5 py-2.5 border border-slate-200 text-slate-600 font-semibold rounded-xl text-sm hover:bg-slate-100 hover:text-slate-800 transition-all duration-200">
                Reset
            </button>
            <button type="submit" wire:loading.attr="disabled"
                    class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl text-sm transition-all duration-200 flex items-center gap-2 shadow-lg shadow-indigo-600/10 disabled:opacity-75 disabled:cursor-not-allowed">
                <!-- Saving Spinner -->
                <svg wire:loading wire:target="save" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Simpan Produk</span>
            </button>
        </div>
    </form>
</div>
