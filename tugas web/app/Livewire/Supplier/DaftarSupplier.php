<?php

namespace App\Livewire\Supplier;

use App\Models\Supplier;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class DaftarSupplier extends Component
{
    use WithPagination;

    public bool $showModal = false;

    public string $search = '';

    public ?int $editId = null;

    public string $nama_supplier = '';

    public string $alamat = '';

    public string $telepon = '';

    public string $email = '';

    public string $sortField = 'nama_supplier';

    public string $sortDirection = 'asc';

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
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
    }

    protected function rules(): array
    {
        $unique = 'unique:suppliers,email';

        if ($this->editId) {
            $unique .= ','.$this->editId;
        }

        return [
            'nama_supplier' => ['required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255', $unique],
        ];
    }

    public function save(): void
    {
        $this->validate();

        if ($this->editId) {
            $supplier = Supplier::findOrFail($this->editId);
            $supplier->update([
                'nama_supplier' => $this->nama_supplier,
                'alamat' => $this->alamat,
                'telepon' => $this->telepon,
                'email' => $this->email,
            ]);
            session()->flash('success', 'Supplier berhasil diperbarui!');
        } else {
            Supplier::create([
                'nama_supplier' => $this->nama_supplier,
                'alamat' => $this->alamat,
                'telepon' => $this->telepon,
                'email' => $this->email,
            ]);
            session()->flash('success', 'Supplier berhasil ditambahkan!');
        }

        $this->closeModal();
        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $supplier = Supplier::findOrFail($id);
        $this->editId = $supplier->id;
        $this->nama_supplier = $supplier->nama_supplier;
        $this->alamat = $supplier->alamat ?? '';
        $this->telepon = $supplier->telepon ?? '';
        $this->email = $supplier->email ?? '';
        $this->showModal = true;
    }

    public function delete(int $id): void
    {
        Supplier::findOrFail($id)->delete();
        session()->flash('success', 'Supplier berhasil dihapus!');
    }

    public function resetForm(): void
    {
        $this->reset(['nama_supplier', 'alamat', 'telepon', 'email', 'editId']);
    }

    public function render(): View
    {
        $suppliers = Supplier::query()
            ->when($this->search, function ($query) {
                $query->where('nama_supplier', 'like', '%'.$this->search.'%')
                    ->orWhere('telepon', 'like', '%'.$this->search.'%')
                    ->orWhere('email', 'like', '%'.$this->search.'%');
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);

        return view('livewire.supplier.daftar-supplier', [
            'suppliers' => $suppliers,
        ])->layout('layouts.app');
    }
}