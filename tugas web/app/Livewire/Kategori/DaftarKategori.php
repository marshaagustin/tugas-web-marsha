<?php

namespace App\Livewire\Kategori;

use App\Models\Kategori;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class DaftarKategori extends Component
{
    use WithPagination;

    public bool $showModal = false;

    public string $search = '';

    public string $nama_kategori = '';

    public ?int $editId = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openModal(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
    }

    protected function rules(): array
    {
        $unique = 'unique:kategoris,nama_kategori';

        if ($this->editId) {
            $unique .= ','.$this->editId;
        }

        return [
            'nama_kategori' => ['required', 'string', 'max:255', $unique],
        ];
    }

    public function save(): void
    {
        $this->validate();

        if ($this->editId) {
            $kategori = Kategori::findOrFail($this->editId);
            $kategori->update(['nama_kategori' => $this->nama_kategori]);
            session()->flash('success', 'Kategori berhasil diperbarui!');
        } else {
            Kategori::create(['nama_kategori' => $this->nama_kategori]);
            session()->flash('success', 'Kategori berhasil ditambahkan!');
        }

        $this->closeModal();
        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $kategori = Kategori::findOrFail($id);
        $this->editId = $kategori->id;
        $this->nama_kategori = $kategori->nama_kategori;
        $this->showModal = true;
    }

    public function delete(int $id): void
    {
        Kategori::findOrFail($id)->delete();
        session()->flash('success', 'Kategori berhasil dihapus!');
    }

    public function resetForm(): void
    {
        $this->reset(['nama_kategori', 'editId']);
    }

    public function render(): View
    {
        $categories = Kategori::withCount('produks')
            ->when($this->search, function ($query) {
                $query->where('nama_kategori', 'like', '%'.$this->search.'%');
            })
            ->orderBy('nama_kategori')
            ->paginate(10);

        return view('livewire.kategori.daftar-kategori', [
            'categories' => $categories,
        ])->layout('layouts.app');
    }
}
