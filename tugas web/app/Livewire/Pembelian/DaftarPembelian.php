<?php

namespace App\Livewire\Pembelian;

use App\Models\DetailPembelian;
use App\Models\Pembelian;
use App\Models\Produk;
use App\Models\Supplier;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class DaftarPembelian extends Component
{
    use WithPagination;

    public bool $showModal = false;

    public string $search = '';

    public string $sortField = 'created_at';

    public string $sortDirection = 'desc';

    public ?int $editId = null;

    public string $kode_pembelian = '';

    public ?string $supplier_id = '';

    public string $tanggal = '';

    public array $items = [];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }

        $this->resetPage();
    }

    public function openModal(): void
    {
        $this->resetForm();
        $this->generateKode();
        $this->tanggal = now()->format('Y-m-d');
        $this->addItem();
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
    }

    public function generateKode(): void
    {
        if ($this->editId) {
            return;
        }

        $prefix = 'PBL-'.now()->format('Ymd').'-';
        $last = Pembelian::where('kode_pembelian', 'like', $prefix.'%')
            ->orderBy('id', 'desc')
            ->first();

        $number = $last ? (int) substr($last->kode_pembelian, -3) + 1 : 1;
        $this->kode_pembelian = $prefix.str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    public function addItem(): void
    {
        $this->items[] = [
            'produk_id' => '',
            'jumlah' => 1,
            'harga_beli' => null,
            'subtotal' => 0,
        ];
    }

    public function removeItem(int $index): void
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }

    public function updatedItems(int $index, string $field): void
    {
        if ($field === 'produk_id' && ! empty($this->items[$index]['produk_id'])) {
            $produk = Produk::find($this->items[$index]['produk_id']);
            if ($produk && $produk->harga_beli) {
                $this->items[$index]['harga_beli'] = (float) $produk->harga_beli;
            }
        }

        $this->calculateSubtotal($index);
    }

    public function calculateSubtotal(int $index): void
    {
        $jumlah = (int) ($this->items[$index]['jumlah'] ?? 0);
        $hargaBeli = (float) ($this->items[$index]['harga_beli'] ?? 0);
        $this->items[$index]['subtotal'] = $jumlah * $hargaBeli;
    }

    protected function rules(): array
    {
        return [
            'kode_pembelian' => ['required', 'string', 'max:50', 'unique:pembelians,kode_pembelian,'.($this->editId ?? 'NULL').',id'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'tanggal' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.produk_id' => ['required', 'exists:produks,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'items.*.harga_beli' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function save(): void
    {
        $this->validate();

        $total = collect($this->items)->sum('subtotal');

        if ($this->editId) {
            $pembelian = Pembelian::findOrFail($this->editId);
            $pembelian->update([
                'kode_pembelian' => $this->kode_pembelian,
                'supplier_id' => $this->supplier_id,
                'tanggal' => $this->tanggal,
                'total' => $total,
            ]);

            $pembelian->detailPembelians()->delete();

            foreach ($this->items as $item) {
                DetailPembelian::create([
                    'pembelian_id' => $pembelian->id,
                    'produk_id' => $item['produk_id'],
                    'jumlah' => $item['jumlah'],
                    'harga_beli' => $item['harga_beli'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            session()->flash('success', 'Pembelian berhasil diperbarui!');
        } else {
            $pembelian = Pembelian::create([
                'kode_pembelian' => $this->kode_pembelian,
                'supplier_id' => $this->supplier_id,
                'tanggal' => $this->tanggal,
                'total' => $total,
            ]);

            foreach ($this->items as $item) {
                DetailPembelian::create([
                    'pembelian_id' => $pembelian->id,
                    'produk_id' => $item['produk_id'],
                    'jumlah' => $item['jumlah'],
                    'harga_beli' => $item['harga_beli'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            session()->flash('success', 'Pembelian berhasil ditambahkan!');
        }

        $this->closeModal();
        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $pembelian = Pembelian::with('detailPembelians.produk')->findOrFail($id);
        $this->editId = $pembelian->id;
        $this->kode_pembelian = $pembelian->kode_pembelian;
        $this->supplier_id = (string) $pembelian->supplier_id;
        $this->tanggal = $pembelian->tanggal->format('Y-m-d');
        $this->items = $pembelian->detailPembelians->map(function ($detail) {
            return [
                'produk_id' => (string) $detail->produk_id,
                'jumlah' => $detail->jumlah,
                'harga_beli' => (float) $detail->harga_beli,
                'subtotal' => (float) $detail->subtotal,
            ];
        })->toArray();

        $this->showModal = true;
    }

    public function delete(int $id): void
    {
        Pembelian::findOrFail($id)->delete();
        session()->flash('success', 'Pembelian berhasil dihapus!');
    }

    public function resetForm(): void
    {
        $this->reset(['kode_pembelian', 'supplier_id', 'tanggal', 'items', 'editId']);
    }

    public function render(): View
    {
        $pembelians = Pembelian::with('supplier')
            ->when($this->search, function ($query) {
                $query->where('kode_pembelian', 'like', '%'.$this->search.'%')
                    ->orWhereHas('supplier', function ($q) {
                        $q->where('nama_supplier', 'like', '%'.$this->search.'%');
                    });
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);

        $suppliers = Supplier::orderBy('nama_supplier')->get();
        $products = Produk::orderBy('nama')->get();

        return view('livewire.pembelian.daftar-pembelian', [
            'pembelians' => $pembelians,
            'suppliers' => $suppliers,
            'products' => $products,
        ])->layout('layouts.app');
    }
}