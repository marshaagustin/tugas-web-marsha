<div class="py-6 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Daftar Pembelian</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola transaksi pembelian barang dari supplier.</p>
        </div>
        <div class="text-sm text-slate-500">
            <span class="text-slate-800 font-medium">Pembelian</span>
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
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari pembelian..."
                       class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm">
            </div>
            <button wire:click="openModal"
                    class="inline-flex items-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl text-sm transition-all duration-200 shadow-lg shadow-indigo-600/10">
                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah Pembelian
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="px-6 py-3 text-left">
                            <button wire:click="sortBy('kode_pembelian')" class="group inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 uppercase tracking-wider hover:text-slate-700 transition-colors duration-150">
                                Kode
                                <span class="flex flex-col leading-none">
                                    <svg class="w-3 h-3 -mb-0.5 {{ $sortField === 'kode_pembelian' && $sortDirection === 'asc' ? 'text-indigo-600' : 'text-slate-300 group-hover:text-slate-400' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 3l-7 7h14l-7-7z"/>
                                    </svg>
                                    <svg class="w-3 h-3 -mt-0.5 {{ $sortField === 'kode_pembelian' && $sortDirection === 'desc' ? 'text-indigo-600' : 'text-slate-300 group-hover:text-slate-400' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 17l7-7H3l7 7z"/>
                                    </svg>
                                </span>
                            </button>
                        </th>
                        <th class="px-6 py-3 text-left">
                            <button wire:click="sortBy('supplier_id')" class="group inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 uppercase tracking-wider hover:text-slate-700 transition-colors duration-150">
                                Supplier
                                <span class="flex flex-col leading-none">
                                    <svg class="w-3 h-3 -mb-0.5 {{ $sortField === 'supplier_id' && $sortDirection === 'asc' ? 'text-indigo-600' : 'text-slate-300 group-hover:text-slate-400' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 3l-7 7h14l-7-7z"/>
                                    </svg>
                                    <svg class="w-3 h-3 -mt-0.5 {{ $sortField === 'supplier_id' && $sortDirection === 'desc' ? 'text-indigo-600' : 'text-slate-300 group-hover:text-slate-400' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 17l7-7H3l7 7z"/>
                                    </svg>
                                </span>
                            </button>
                        </th>
                        <th class="px-6 py-3 text-left">
                            <button wire:click="sortBy('tanggal')" class="group inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 uppercase tracking-wider hover:text-slate-700 transition-colors duration-150">
                                Tanggal
                                <span class="flex flex-col leading-none">
                                    <svg class="w-3 h-3 -mb-0.5 {{ $sortField === 'tanggal' && $sortDirection === 'asc' ? 'text-indigo-600' : 'text-slate-300 group-hover:text-slate-400' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 3l-7 7h14l-7-7z"/>
                                    </svg>
                                    <svg class="w-3 h-3 -mt-0.5 {{ $sortField === 'tanggal' && $sortDirection === 'desc' ? 'text-indigo-600' : 'text-slate-300 group-hover:text-slate-400' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 17l7-7H3l7 7z"/>
                                    </svg>
                                </span>
                            </button>
                        </th>
                        <th class="px-6 py-3 text-right">
                            <button wire:click="sortBy('total')" class="group inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 uppercase tracking-wider hover:text-slate-700 transition-colors duration-150">
                                Total
                                <span class="flex flex-col leading-none">
                                    <svg class="w-3 h-3 -mb-0.5 {{ $sortField === 'total' && $sortDirection === 'asc' ? 'text-indigo-600' : 'text-slate-300 group-hover:text-slate-400' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 3l-7 7h14l-7-7z"/>
                                    </svg>
                                    <svg class="w-3 h-3 -mt-0.5 {{ $sortField === 'total' && $sortDirection === 'desc' ? 'text-indigo-600' : 'text-slate-300 group-hover:text-slate-400' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 17l7-7H3l7 7z"/>
                                    </svg>
                                </span>
                            </button>
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse ($pembelians as $pembelian)
                        <tr class="hover:bg-slate-50/50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-medium bg-indigo-50 text-indigo-700">
                                    {{ $pembelian->kode_pembelian }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-800">{{ $pembelian->supplier?->nama_supplier ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $pembelian->tanggal->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium text-slate-800">Rp {{ number_format($pembelian->total, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                <button wire:click="edit({{ $pembelian->id }})"
                                        class="inline-flex items-center px-3 py-1.5 border border-slate-200 text-slate-600 font-medium rounded-lg text-xs hover:bg-slate-100 transition-all duration-200 mr-2">
                                    <svg class="h-3.5 w-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                                    </svg>
                                    Edit
                                </button>
                                <button wire:click="delete({{ $pembelian->id }})"
                                        wire:confirm="Yakin ingin menghapus pembelian '{{ $pembelian->kode_pembelian }}'?"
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
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center gap-2">
                                    <svg class="h-10 w-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                                    </svg>
                                    <p class="text-sm text-slate-500">Belum ada pembelian.</p>
                                    <button wire:click="openModal" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                                        Tambah pembelian pertama
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pembelians->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $pembelians->links() }}
            </div>
        @endif
    </div>

    <x-dialog-modal wire:model.live="showModal" maxWidth="2xl">
        <x-slot name="title">
            <span class="text-lg font-semibold text-slate-800">{{ $editId ? 'Edit Pembelian' : 'Tambah Pembelian Baru' }}</span>
        </x-slot>

        <x-slot name="content">
            <form wire:submit="save" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="modal_kode_pembelian" class="block text-sm font-medium text-slate-600 mb-1">Kode Pembelian</label>
                        <input type="text" id="modal_kode_pembelian" wire:model="kode_pembelian"
                               class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm bg-slate-50 @error('kode_pembelian') border-rose-300 @enderror" readonly>
                        @error('kode_pembelian') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="modal_supplier_id" class="block text-sm font-medium text-slate-600 mb-1">Supplier</label>
                        <select id="modal_supplier_id" wire:model="supplier_id"
                                class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm @error('supplier_id') border-rose-300 @enderror">
                            <option value="">Pilih Supplier...</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->nama_supplier }}</option>
                            @endforeach
                        </select>
                        @error('supplier_id') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="modal_tanggal" class="block text-sm font-medium text-slate-600 mb-1">Tanggal</label>
                        <input type="date" id="modal_tanggal" wire:model="tanggal"
                               class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm @error('tanggal') border-rose-300 @enderror">
                        @error('tanggal') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-sm font-semibold text-slate-700">Detail Barang</h4>
                        <button type="button" wire:click="addItem"
                                class="inline-flex items-center px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg text-xs transition-all duration-200">
                            <svg class="h-3.5 w-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            Tambah Barang
                        </button>
                    </div>

                    @error('items') <p class="mb-2 text-xs text-rose-500">{{ $message }}</p> @enderror

                    <div class="space-y-2">
                        @foreach ($items as $index => $item)
                            <div class="flex items-start gap-2 p-3 bg-slate-50 border border-slate-100 rounded-lg">
                                <div class="flex-1 grid grid-cols-12 gap-2">
                                    <div class="col-span-5">
                                        <select wire:model.live="items.{{ $index }}.produk_id"
                                                class="w-full px-2 py-1.5 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-xs @error('items.' . $index . '.produk_id') border-rose-300 @enderror">
                                            <option value="">Pilih Produk...</option>
                                            @foreach ($products as $product)
                                                <option value="{{ $product->id }}">{{ $product->kode_produk }} - {{ $product->nama }}</option>
                                            @endforeach
                                        </select>
                                        @error('items.' . $index . '.produk_id') <p class="mt-0.5 text-xs text-rose-500">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="col-span-2">
                                        <input type="number" wire:model.live="items.{{ $index }}.jumlah" min="1"
                                               class="w-full px-2 py-1.5 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-xs @error('items.' . $index . '.jumlah') border-rose-300 @enderror" placeholder="Qty">
                                        @error('items.' . $index . '.jumlah') <p class="mt-0.5 text-xs text-rose-500">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="col-span-3">
                                        <input type="number" wire:model.live="items.{{ $index }}.harga_beli" min="0" step="100"
                                               class="w-full px-2 py-1.5 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-xs @error('items.' . $index . '.harga_beli') border-rose-300 @enderror" placeholder="Harga">
                                        @error('items.' . $index . '.harga_beli') <p class="mt-0.5 text-xs text-rose-500">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="col-span-2 flex items-center justify-end pr-1">
                                        <span class="text-xs font-semibold text-slate-700">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                                    </div>
                                </div>
                                <button type="button" wire:click="removeItem({{ $index }})"
                                        class="p-1.5 text-rose-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-all duration-200 flex-shrink-0">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex justify-end">
                    <div class="p-3 bg-indigo-50 border border-indigo-100 rounded-lg text-right">
                        <p class="text-xs text-indigo-600 font-medium uppercase tracking-wider">Total</p>
                        <p class="text-xl font-bold text-indigo-800">Rp {{ number_format(collect($items)->sum('subtotal'), 0, ',', '.') }}</p>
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
                    <span>{{ $editId ? 'Simpan Perubahan' : 'Simpan Pembelian' }}</span>
                </button>
            </div>
        </x-slot>
    </x-dialog-modal>
</div>