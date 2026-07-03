<div class="py-6 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Daftar Produk</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola inventaris produk toko Anda.</p>
        </div>
        <div class="text-sm text-slate-500">
            <span class="text-slate-800 font-medium">Produk</span>
        </div>
    </div>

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

    <div class="bg-white rounded-2xl shadow-xl shadow-slate-100 border border-slate-100 overflow-hidden">
        <div class="p-4 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="relative max-w-xs">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari produk..."
                       class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm">
            </div>
            <button wire:click="openModal"
                    class="inline-flex items-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl text-sm transition-all duration-200 shadow-lg shadow-indigo-600/10">
                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah Produk
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="px-6 py-3 text-left">
                            <button wire:click="sortBy('kode_produk')" class="flex items-center gap-1 text-xs font-semibold text-slate-500 uppercase tracking-wider hover:text-slate-800 transition-colors">
                                Kode
                                @if ($sortField === 'kode_produk')
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        @if ($sortDirection === 'asc')
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5" />
                                        @else
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                        @endif
                                    </svg>
                                @endif
                            </button>
                        </th>
                        <th class="px-6 py-3 text-left">
                            <button wire:click="sortBy('nama')" class="flex items-center gap-1 text-xs font-semibold text-slate-500 uppercase tracking-wider hover:text-slate-800 transition-colors">
                                Nama Produk
                                @if ($sortField === 'nama')
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        @if ($sortDirection === 'asc')
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5" />
                                        @else
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                        @endif
                                    </svg>
                                @endif
                            </button>
                        </th>
                        <th class="px-6 py-3 text-left">
                            <button wire:click="sortBy('kategori_id')" class="flex items-center gap-1 text-xs font-semibold text-slate-500 uppercase tracking-wider hover:text-slate-800 transition-colors">
                                Kategori
                                @if ($sortField === 'kategori_id')
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        @if ($sortDirection === 'asc')
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5" />
                                        @else
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                        @endif
                                    </svg>
                                @endif
                            </button>
                        </th>
                        <th class="px-6 py-3 text-left">
                            <button wire:click="sortBy('merk')" class="flex items-center gap-1 text-xs font-semibold text-slate-500 uppercase tracking-wider hover:text-slate-800 transition-colors">
                                Merk
                                @if ($sortField === 'merk')
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        @if ($sortDirection === 'asc')
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5" />
                                        @else
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                        @endif
                                    </svg>
                                @endif
                            </button>
                        </th>
                        <th class="px-6 py-3 text-right">
                            <button wire:click="sortBy('harga_jual')" class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 uppercase tracking-wider hover:text-slate-800 transition-colors">
                                Harga Jual
                                @if ($sortField === 'harga_jual')
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        @if ($sortDirection === 'asc')
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5" />
                                        @else
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                        @endif
                                    </svg>
                                @endif
                            </button>
                        </th>
                        <th class="px-6 py-3 text-right">
                            <button wire:click="sortBy('stok')" class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 uppercase tracking-wider hover:text-slate-800 transition-colors">
                                Stok
                                @if ($sortField === 'stok')
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        @if ($sortDirection === 'asc')
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5" />
                                        @else
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                        @endif
                                    </svg>
                                @endif
                            </button>
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse ($products as $product)
                        <tr class="hover:bg-slate-50/50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-medium bg-indigo-50 text-indigo-700">
                                    {{ $product->kode_produk }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-800">{{ $product->nama }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $product->kategori?->nama_kategori ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $product->merk ?: '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium text-slate-800">
                                Rp {{ number_format($product->harga_jual, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                                @php
                                    $stokClass = $product->stok <= 0 ? 'text-rose-600 font-semibold' : ($product->stok <= 5 ? 'text-amber-600 font-semibold' : 'text-slate-600');
                                @endphp
                                <span class="{{ $stokClass }}">{{ $product->stok }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                <button wire:click="edit({{ $product->id }})"
                                        class="inline-flex items-center px-3 py-1.5 border border-slate-200 text-slate-600 font-medium rounded-lg text-xs hover:bg-slate-100 transition-all duration-200 mr-2">
                                    <svg class="h-3.5 w-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                                    </svg>
                                    Edit
                                </button>
                                <button wire:click="delete({{ $product->id }})"
                                        wire:confirm="Yakin ingin menghapus produk '{{ $product->nama }}'?"
                                        class="inline-flex items-center px-3 py-1.5 border border-rose-200 text-rose-600 font-medium rounded-lg text-xs hover:bg-rose-50 transition-all duration-200">
                                    <svg class="h-3.5 w-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                    </svg>
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center gap-2">
                                    <svg class="h-10 w-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m6 4.125l2.25 2.25m0 0l2.25-2.25M12 11.625l2.25-2.25M12 11.625l-2.25 2.25M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                                    </svg>
                                    <p class="text-sm text-slate-500">Belum ada produk.</p>
                                    <button wire:click="openModal" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                                        Tambah produk pertama
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    <x-dialog-modal wire:model.live="showModal" maxWidth="2xl">
        <x-slot name="title">
            <span class="text-lg font-semibold text-slate-800">{{ $editId ? 'Edit Produk' : 'Tambah Produk Baru' }}</span>
        </x-slot>

        <x-slot name="content">
            <form wire:submit="save" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-5">
                        <h4 class="text-sm font-semibold text-slate-700 border-b border-slate-100 pb-1">Informasi Produk</h4>

                        <div>
                            <label for="modal_kode_produk" class="block text-sm font-medium text-slate-600 mb-1">Kode Produk</label>
                            <div class="flex gap-2">
                                <div class="relative flex-1">
                                    <input type="text" id="modal_kode_produk" wire:model="kode_produk"
                                           class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm @error('kode_produk') border-rose-300 @enderror">
                                </div>
                                <button type="button" wire:click="generateKode"
                                        class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg text-sm">
                                    Acak
                                </button>
                            </div>
                            @error('kode_produk') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="modal_nama" class="block text-sm font-medium text-slate-600 mb-1">Nama Produk</label>
                            <input type="text" id="modal_nama" wire:model="nama" placeholder="Masukkan nama produk..."
                                   class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm @error('nama') border-rose-300 @enderror">
                            @error('nama') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="modal_kategori_id" class="block text-sm font-medium text-slate-600 mb-1">Kategori</label>
                            <select id="modal_kategori_id" wire:model="kategori_id"
                                    class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm @error('kategori_id') border-rose-300 @enderror">
                                <option value="">Pilih Kategori...</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->nama_kategori }}</option>
                                @endforeach
                            </select>
                            @error('kategori_id') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="modal_merk" class="block text-sm font-medium text-slate-600 mb-1">Merk / Brand (Opsional)</label>
                            <input type="text" id="modal_merk" wire:model="merk" placeholder="Masukkan merk..."
                                   class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm">
                        </div>
                    </div>

                    <div class="space-y-5">
                        <h4 class="text-sm font-semibold text-slate-700 border-b border-slate-100 pb-1">Harga & Stok</h4>

                        <div>
                            <label for="modal_harga_beli" class="block text-sm font-medium text-slate-600 mb-1">Harga Beli (Rp)</label>
                            <input type="number" id="modal_harga_beli" wire:model.live="harga_beli" placeholder="0"
                                   class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm @error('harga_beli') border-rose-300 @enderror">
                            @error('harga_beli') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="modal_harga_jual" class="block text-sm font-medium text-slate-600 mb-1">Harga Jual (Rp)</label>
                            <input type="number" id="modal_harga_jual" wire:model.live="harga_jual" placeholder="0"
                                   class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm @error('harga_jual') border-rose-300 @enderror">
                            @error('harga_jual') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="modal_diskon" class="block text-sm font-medium text-slate-600 mb-1">Diskon (%)</label>
                                <input type="number" id="modal_diskon" wire:model.live="diskon" min="0" max="100" placeholder="0"
                                       class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm @error('diskon') border-rose-300 @enderror">
                                @error('diskon') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="modal_stok" class="block text-sm font-medium text-slate-600 mb-1">Stok</label>
                                <input type="number" id="modal_stok" wire:model="stok" min="0" placeholder="0"
                                       class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm @error('stok') border-rose-300 @enderror">
                                @error('stok') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        @if(is_numeric($harga_beli) && is_numeric($harga_jual) && $harga_jual > 0)
                            <div class="p-3 bg-slate-50 border border-slate-100 rounded-lg space-y-1.5 text-xs text-slate-600">
                                <p class="font-semibold text-slate-700">Analisis Margin</p>
                                @php
                                    $profit = $harga_jual - $harga_beli;
                                    $percent = $harga_beli > 0 ? ($profit / $harga_beli) * 100 : 0;
                                @endphp
                                <div class="flex justify-between">
                                    <span>Margin:</span>
                                    <span class="font-bold {{ $profit >= 0 ? 'text-indigo-600' : 'text-rose-600' }}">
                                        Rp {{ number_format($profit, 0, ',', '.') }} ({{ number_format($percent, 1) }}%)
                                    </span>
                                </div>
                                @if(is_numeric($diskon) && $diskon > 0)
                                    @php $finalPrice = $harga_jual - ($harga_jual * $diskon / 100); @endphp
                                    <div class="flex justify-between border-t border-slate-200/50 pt-1.5">
                                        <span>Harga setelah diskon:</span>
                                        <span class="font-bold text-emerald-600">Rp {{ number_format($finalPrice, 0, ',', '.') }}</span>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </form>
        </x-slot>

        <x-slot name="footer">
            <div class="flex justify-end gap-3">
                <button type="button" wire:click="closeModal"
                        class="px-4 py-2 border border-slate-200 text-slate-600 font-semibold rounded-lg text-sm hover:bg-slate-100 transition-all duration-200">
                    Batal
                </button>
                <button type="button" wire:click="save" wire:loading.attr="disabled"
                        class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg text-sm transition-all duration-200 shadow-lg shadow-indigo-600/10 disabled:opacity-75 disabled:cursor-not-allowed inline-flex items-center gap-2">
                    <svg wire:loading wire:target="save" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>{{ $editId ? 'Simpan Perubahan' : 'Simpan Produk' }}</span>
                </button>
            </div>
        </x-slot>
    </x-dialog-modal>
</div>
