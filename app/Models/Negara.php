<?php

namespace App\Models;

use Database\Factories\NegaraFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Negara extends Model
{
    /** @use HasFactory<NegaraFactory> */
    use HasFactory;

    protected $table = 'negara';

    /** @var list<string> */
    protected $fillable = [
        'legacy_id',
        'nama',
    ];

    /**
     * @return HasMany<Provinsi, $this>
     */
    public function provinsi(): HasMany
    {
        return $this->hasMany(Provinsi::class, 'negara_id');
    }
}
