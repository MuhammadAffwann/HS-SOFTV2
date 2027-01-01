<?php

namespace App\Models;

use Database\Factories\TindakanPerUnitFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TindakanPerUnit extends Model
{
    /** @use HasFactory<TindakanPerUnitFactory> */
    use HasFactory;

    protected $table = 'tindakanperunit';

    /** @var list<string> */
    protected $fillable = [
        'legacy_id',
        'tindakan_id',
        'id_unit',
        'poli_id',
        'tarif',
        'tarif_perawat',
        'fee_hs',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id_unit' => 'integer',
            'tarif' => 'decimal:2',
            'tarif_perawat' => 'decimal:2',
            'fee_hs' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<Tindakan, $this>
     */
    public function tindakan(): BelongsTo
    {
        return $this->belongsTo(Tindakan::class, 'tindakan_id');
    }

    /**
     * @return BelongsTo<Poli, $this>
     */
    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class, 'poli_id');
    }
}
