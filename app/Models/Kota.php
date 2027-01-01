<?php

namespace App\Models;

use Database\Factories\KotaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kota extends Model
{
    /** @use HasFactory<KotaFactory> */
    use HasFactory;

    protected $table = 'kota';

    /** @var list<string> */
    protected $fillable = [
        'legacy_id',
        'provinsi_id',
        'nama',
        'id_administrative_code',
    ];

    /**
     * @return BelongsTo<Provinsi, $this>
     */
    public function provinsi(): BelongsTo
    {
        return $this->belongsTo(Provinsi::class, 'provinsi_id');
    }

    /**
     * @return HasMany<Kecamatan, $this>
     */
    public function kecamatan(): HasMany
    {
        return $this->hasMany(Kecamatan::class, 'kota_id');
    }
}
