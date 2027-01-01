<?php

namespace App\Models;

use Database\Factories\BiayaRacikPerAsuransiFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BiayaRacikPerAsuransi extends Model
{
    /** @use HasFactory<BiayaRacikPerAsuransiFactory> */
    use HasFactory;

    protected $table = 'biaya_racik_per_asuransi';

    /** @var list<string> */
    protected $fillable = [
        'legacy_id',
        'asuransi_id',
        'harga',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<Asuransi, $this>
     */
    public function asuransi(): BelongsTo
    {
        return $this->belongsTo(Asuransi::class, 'asuransi_id');
    }
}
