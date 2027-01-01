<?php

namespace App\Models;

use Database\Factories\TipeIgdFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipeIgd extends Model
{
    /** @use HasFactory<TipeIgdFactory> */
    use HasFactory;

    protected $table = 'tipe_igd';

    /** @var list<string> */
    protected $fillable = [
        'legacy_id',
        'nama',
        'harga',
        'jumlah_bed',
        'aktif',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'jumlah_bed' => 'integer',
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
