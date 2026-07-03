<?php

namespace App\Livewire\Produk;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class DaftarProduk extends Component
{
    use WithPagination;

    public bool $showModal = false;

    public string $search = '';

    public string $sortField = 'created_at';

    public string $sortDirection = 'desc';

    public ?int $editId = null;

    public string $kode_produk = '';

    public string $nama = '';

    public ?string $kategori_id = '';

    public string $merk = '';

    public ?float $harga_beli = null;

    public ?float $harga_jual = null;

    public int $diskon = 0;

    public int $stok = 0;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    protected function rules(): array
    {
        $unique = 'unique:produks,kode_produk';

        if ($this->editId) {
            $unique .= ','.$this->editId;
        }

        return [
            'kode_produk' => ['required', 'string', 'max:50', $unique],
            'nama' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'merk' => ['nullable', 'string', 'max:100'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0', 'gte:harga_beli'],
            'diskon' => ['nullable', 'integer', 'min:0', 'max:100'],
            'stok' => ['required', 'integer', 'min:0'],
        ];
    }

    public function openModal(): void
    {
        $this->resetForm();
        $this->generateKode();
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

        do {
            $code = 'PRD-'.rand(10000, 99999);
        } while (Produk::where('kode_produk', $code)->exists());

        $this->kode_produk = $code;
    }

    public function save(): void
    {
        $this->validate();

        if ($this->editId) {
            $produk = Produk::findOrFail($this->editId);
            $produk->update([
                'kode_produk' => $this->kode_produk,
                'nama' => $this->nama,
                'kategori_id' => $this->kategori_id,
                'merk' => $this->merk,
                'harga_beli' => $this->harga_beli,
                'harga_jual' => $this->harga_jual,
                'diskon' => $this->diskon ?? 0,
                'stok' => $this->stok,
            ]);

            session()->flash('success', 'Produk berhasil diperbarui!');
        } else {
            Produk::create([
                'kode_produk' => $this->kode_produk,
                'nama' => $this->nama,
                'kategori_id' => $this->kategori_id,
                'merk' => $this->merk,
                'harga_beli' => $this->harga_beli,
                'harga_jual' => $this->harga_jual,
                'diskon' => $this->diskon ?? 0,
                'stok' => $this->stok,
            ]);

            session()->flash('success', 'Produk berhasil ditambahkan!');
        }

        $this->closeModal();
        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $produk = Produk::findOrFail($id);
        $this->editId = $produk->id;
        $this->kode_produk = $produk->kode_produk;
        $this->nama = $produk->nama;
        $this->kategori_id = (string) $produk->kategori_id;
        $this->merk = $produk->merk ?? '';
        $this->harga_beli = $produk->harga_beli;
        $this->harga_jual = $produk->harga_jual;
        $this->diskon = $produk->diskon;
        $this->stok = $produk->stok;
        $this->showModal = true;
    }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function delete(int $id): void
    {
        Produk::findOrFail($id)->delete();
        session()->flash('success', 'Produk berhasil dihapus!');
    }

    public function resetForm(): void
    {
        $this->reset(['kode_produk', 'nama', 'kategori_id', 'merk', 'harga_beli', 'harga_jual', 'diskon', 'stok', 'editId']);
    }

    public function render(): View
    {
        $products = Produk::with('kategori')
            ->when($this->search, function ($query) {
                $query->where('nama', 'like', '%'.$this->search.'%')
                    ->orWhere('kode_produk', 'like', '%'.$this->search.'%')
                    ->orWhere('merk', 'like', '%'.$this->search.'%');
            })
            ->orderBy($this->sortField, $this->sortDirection)->paginate(10);
        $categories = Kategori::orderBy('nama_kategori')->get();

        return view('livewire.produk.daftar-produk', [
            'products' => $products,
            'categories' => $categories,
        ])->layout('layouts.app');
    }
}
