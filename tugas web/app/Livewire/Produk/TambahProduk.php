<?php

namespace App\Livewire\Produk;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class TambahProduk extends Component
{
    public string $kode_produk = '';

    public string $nama = '';

    public ?string $kategori_id = '';

    public string $merk = '';

    public ?float $harga_beli = null;

    public ?float $harga_jual = null;

    public int $diskon = 0;

    public int $stok = 0;

    /**
     * Initialize the component and auto-generate the product code.
     */
    public function mount(): void
    {
        $this->generateKode();
    }

    /**
     * Auto-generate a unique product code.
     */
    public function generateKode(): void
    {
        do {
            $code = 'PRD-'.rand(10000, 99999);
        } while (Produk::where('kode_produk', $code)->exists());

        $this->kode_produk = $code;
    }

    /**
     * Define the validation rules.
     *
     * @return array<string, array<int, string>>
     */
    protected function rules(): array
    {
        return [
            'kode_produk' => ['required', 'string', 'max:50', 'unique:produks,kode_produk'],
            'nama' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'merk' => ['nullable', 'string', 'max:100'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0', 'gte:harga_beli'],
            'diskon' => ['nullable', 'integer', 'min:0', 'max:100'],
            'stok' => ['required', 'integer', 'min:0'],
        ];
    }

    /**
     * Save the product to the database.
     */
    public function save(): void
    {
        $this->validate();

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

        // Reset all fields except auto-generating a new code
        $this->reset(['nama', 'kategori_id', 'merk', 'harga_beli', 'harga_jual', 'diskon', 'stok']);
        $this->generateKode();
    }

    /**
     * Render the Livewire component.
     */
    public function render(): View
    {
        $categories = Kategori::orderBy('nama_kategori')->get();

        return view('livewire.produk.tambah-produk', [
            'categories' => $categories,
        ])->layout('layouts.app');
    }
}
