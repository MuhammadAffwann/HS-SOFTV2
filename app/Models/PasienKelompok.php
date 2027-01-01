<?php

namespace App\Models;

use Database\Factories\PasienKelompokFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PasienKelompok extends Model
{
    /** @use HasFactory<PasienKelompokFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'pasien_kelompok';

    /** @var list<string> */
    protected $fillable = [
        'legacy_id',
        'nama',
        'kategori',
        'persen_diskon',
        'aktif',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'kategori' => 'integer',
            'persen_diskon' => 'integer',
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
