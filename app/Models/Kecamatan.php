<?php

namespace App\Models;

use Database\Factories\KecamatanFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kecamatan extends Model
{
    /** @use HasFactory<KecamatanFactory> */
    use HasFactory;

    protected $table = 'kecamatan';

    /** @var list<string> */
    protected $fillable = [
        'legacy_id',
        'kota_id',
        'nama',
        'id_administrative_code',
    ];

    /**
     * @return BelongsTo<Kota, $this>
     */
    public function kota(): BelongsTo
    {
        return $this->belongsTo(Kota::class, 'kota_id');
    }

    /**
     * @return HasMany<Wilayah, $this>
     */
    public function wilayah(): HasMany
    {
        return $this->hasMany(Wilayah::class, 'kecamatan_id');
    }
}
