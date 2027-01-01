<?php

namespace App\Models;

use Database\Factories\JenisPajakFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JenisPajak extends Model
{
    /** @use HasFactory<JenisPajakFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'jenis_pajak';

    /** @var list<string> */
    protected $fillable = [
        'legacy_id',
        'nama',
        'persen_pajak',
        'aktif',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'persen_pajak' => 'decimal:2',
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
