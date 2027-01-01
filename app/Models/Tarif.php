<?php

namespace App\Models;

use Database\Factories\TarifFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tarif extends Model
{
    /** @use HasFactory<TarifFactory> */
    use HasFactory;

    protected $table = 'tarif';

    /** @var list<string> */
    protected $fillable = [
        'legacy_id',
        'id_unit',
        'id_produk',
        'pasien_kelompok_id',
        'rujukan_id',
        'harga',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id_unit' => 'integer',
            'id_produk' => 'integer',
            'harga' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<PasienKelompok, $this>
     */
    public function pasienKelompok(): BelongsTo
    {
        return $this->belongsTo(PasienKelompok::class, 'pasien_kelompok_id');
    }

    /**
     * @return BelongsTo<Rujukan, $this>
     */
    public function rujukan(): BelongsTo
    {
        return $this->belongsTo(Rujukan::class, 'rujukan_id');
    }
}
