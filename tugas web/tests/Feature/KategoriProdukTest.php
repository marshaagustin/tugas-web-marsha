<?php

namespace Tests\Feature;

use App\Livewire\Kategori\DaftarKategori;
use App\Livewire\Produk\DaftarProduk;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class KategoriProdukTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test category creation and database insertion.
     */
    public function test_kategori_can_be_created(): void
    {
        $kategori = Kategori::factory()->create([
            'nama_kategori' => 'Gadget Baru',
        ]);

        $this->assertDatabaseHas('kategoris', [
            'id' => $kategori->id,
            'nama_kategori' => 'Gadget Baru',
        ]);
    }

    /**
     * Test product creation, database insertion, and relationship with category.
     */
    public function test_produk_can_be_created_with_kategori(): void
    {
        $kategori = Kategori::factory()->create([
            'nama_kategori' => 'Elektronik Rumah',
        ]);

        $produk = Produk::factory()->create([
            'kategori_id' => $kategori->id,
            'nama' => 'Kipas Angin Super',
            'kode_produk' => 'PRD-12345',
            'merk' => 'Maspion',
            'harga_beli' => 150000.00,
            'harga_jual' => 200000.00,
            'diskon' => 10,
            'stok' => 50,
        ]);

        $this->assertDatabaseHas('produks', [
            'id' => $produk->id,
            'nama' => 'Kipas Angin Super',
            'kode_produk' => 'PRD-12345',
            'merk' => 'Maspion',
            'harga_beli' => 150000.00,
            'harga_jual' => 200000.00,
            'diskon' => 10,
            'stok' => 50,
        ]);

        // Test belongsTo relationship
        $this->assertEquals('Elektronik Rumah', $produk->kategori->nama_kategori);

        // Test hasMany relationship
        $this->assertTrue($kategori->produks->contains($produk));
    }

    /**
     * Test cascade delete.
     */
    public function test_deleting_kategori_deletes_associated_produks(): void
    {
        $kategori = Kategori::factory()->create();
        $produk = Produk::factory()->create([
            'kategori_id' => $kategori->id,
        ]);

        $this->assertDatabaseHas('produks', ['id' => $produk->id]);

        $kategori->delete();

        $this->assertDatabaseMissing('kategoris', ['id' => $kategori->id]);
        $this->assertDatabaseMissing('produks', ['id' => $produk->id]);
    }

    /**
     * Test that guest users are redirected to login when accessing kategori page.
     */
    public function test_guest_user_cannot_access_kategori_page(): void
    {
        $response = $this->get('/kategori');

        $response->assertRedirect('/login');
    }

    /**
     * Test that authenticated users can access the kategori list page.
     */
    public function test_authenticated_user_can_access_kategori_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/kategori');

        $response->assertStatus(200);
        $response->assertSeeLivewire(DaftarKategori::class);
    }

    /**
     * Test Livewire form validation and save logic for kategori.
     */
    public function test_tambah_kategori_validation_and_save(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(DaftarKategori::class)
            ->call('openModal')
            ->set('nama_kategori', 'Elektronik Baru')
            ->call('save')
            ->assertHasNoErrors()
            ->assertStatus(200);

        $this->assertDatabaseHas('kategoris', [
            'nama_kategori' => 'Elektronik Baru',
        ]);
    }

    /**
     * Test kategori edit functionality.
     */
    public function test_kategori_can_be_edited(): void
    {
        $user = User::factory()->create();
        $kategori = Kategori::factory()->create(['nama_kategori' => 'Lama']);

        Livewire::actingAs($user)
            ->test(DaftarKategori::class)
            ->call('edit', $kategori->id)
            ->assertSet('editId', $kategori->id)
            ->assertSet('nama_kategori', 'Lama')
            ->set('nama_kategori', 'Baru')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('kategoris', [
            'id' => $kategori->id,
            'nama_kategori' => 'Baru',
        ]);
    }

    /**
     * Test kategori delete functionality.
     */
    public function test_kategori_can_be_deleted(): void
    {
        $user = User::factory()->create();
        $kategori = Kategori::factory()->create();

        Livewire::actingAs($user)
            ->test(DaftarKategori::class)
            ->call('delete', $kategori->id);

        $this->assertDatabaseMissing('kategoris', ['id' => $kategori->id]);
    }

    /**
     * Test that guest users are redirected to login when accessing product list page.
     */
    public function test_guest_user_cannot_access_produk_page(): void
    {
        $response = $this->get('/produk');

        $response->assertRedirect('/login');
    }

    /**
     * Test that authenticated users can access the product list page.
     */
    public function test_authenticated_user_can_access_produk_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/produk');

        $response->assertStatus(200);
        $response->assertSeeLivewire(DaftarProduk::class);
    }

    /**
     * Test Livewire form validation and save logic through modal.
     */
    public function test_tambah_produk_validation_and_save(): void
    {
        $user = User::factory()->create();
        $kategori = Kategori::factory()->create();

        Livewire::actingAs($user)
            ->test(DaftarProduk::class)
            ->call('openModal')
            ->set('kode_produk', 'PRD-NEW99')
            ->set('nama', 'Handphone Baru')
            ->set('kategori_id', $kategori->id)
            ->set('merk', 'Xiaomi')
            ->set('harga_beli', 2000000)
            ->set('harga_jual', 2500000)
            ->set('diskon', 10)
            ->set('stok', 15)
            ->call('save')
            ->assertHasNoErrors()
            ->assertStatus(200);

        $this->assertDatabaseHas('produks', [
            'kode_produk' => 'PRD-NEW99',
            'nama' => 'Handphone Baru',
            'kategori_id' => $kategori->id,
            'harga_beli' => 2000000.00,
            'harga_jual' => 2500000.00,
            'diskon' => 10,
            'stok' => 15,
        ]);
    }

    /**
     * Test produk edit functionality.
     */
    public function test_produk_can_be_edited(): void
    {
        $user = User::factory()->create();
        $kategori = Kategori::factory()->create();
        $produk = Produk::factory()->create([
            'kategori_id' => $kategori->id,
            'nama' => 'Produk Lama',
            'harga_jual' => 100000,
        ]);

        Livewire::actingAs($user)
            ->test(DaftarProduk::class)
            ->call('edit', $produk->id)
            ->assertSet('editId', $produk->id)
            ->assertSet('nama', 'Produk Lama')
            ->set('nama', 'Produk Baru')
            ->set('harga_beli', 100000)
            ->set('harga_jual', 150000)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('produks', [
            'id' => $produk->id,
            'nama' => 'Produk Baru',
            'harga_beli' => 100000.00,
            'harga_jual' => 150000.00,
        ]);
    }

    /**
     * Test produk delete functionality.
     */
    public function test_produk_can_be_deleted(): void
    {
        $user = User::factory()->create();
        $produk = Produk::factory()->create();

        Livewire::actingAs($user)
            ->test(DaftarProduk::class)
            ->call('delete', $produk->id);

        $this->assertDatabaseMissing('produks', ['id' => $produk->id]);
    }
}
