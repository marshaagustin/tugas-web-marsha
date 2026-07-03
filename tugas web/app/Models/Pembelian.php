<?php

namespace App\Models;

use Database\Factories\PembelianFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pembelian extends Model
{
    /** @use HasFactory<PembelianFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'kode_pembelian',
        'supplier_id',
        'tanggal',
        'total',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'total' => 'decimal:2',
        ];
    }

    /**
     * Get the supplier that owns the purchase.
     *
     * @return BelongsTo<Supplier, $this>
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    /**
     * Get the detail items for the purchase.
     *
     * @return HasMany<DetailPembelian, $this>
     */
    public function detailPembelians(): HasMany
    {
        return $this->hasMany(DetailPembelian::class, 'pembelian_id');
    }
}