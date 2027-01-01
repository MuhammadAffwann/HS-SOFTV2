<?php

namespace App\Models;

use Database\Factories\ProvinsiFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Provinsi extends Model
{
    /** @use HasFactory<ProvinsiFactory> */
    use HasFactory;

    protected $table = 'provinsi';

    /** @var list<string> */
    protected $fillable = [
        'legacy_id',
        'negara_id',
        'nama',
        'id_administrative_code',
    ];

    /**
     * @return BelongsTo<Negara, $this>
     */
    public function negara(): BelongsTo
    {
        return $this->belongsTo(Negara::class, 'negara_id');
    }

    /**
     * @return HasMany<Kota, $this>
     */
    public function kota(): HasMany
    {
        return $this->hasMany(Kota::class, 'provinsi_id');
    }
}
