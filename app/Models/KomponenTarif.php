<?php

namespace App\Models;

use Database\Factories\KomponenTarifFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KomponenTarif extends Model
{
    /** @use HasFactory<KomponenTarifFactory> */
    use HasFactory;

    protected $table = 'komponen_tarif';

    /** @var list<string> */
    protected $fillable = [
        'legacy_id',
        'nama',
        'aktif',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    #[Scope]
    protected function aktif(Builder $query): Builder
    {
        return $query->where('aktif', true);
    }
}
