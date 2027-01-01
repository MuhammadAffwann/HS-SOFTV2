<?php

namespace App\Models;

use Database\Factories\RuanganFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    /** @use HasFactory<RuanganFactory> */
    use HasFactory;

    protected $table = 'ruangan';

    /** @var list<string> */
    protected $fillable = [
        'legacy_id',
        'kode',
        'nama',
        'kode_ruangan',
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
