<?php

namespace App\Models;

use Database\Factories\TindakanFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tindakan extends Model
{
    /** @use HasFactory<TindakanFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'tindakan';

    /** @var list<string> */
    protected $fillable = [
        'legacy_id',
        'kode',
        'nama',
        'autocharge',
        'reccurent',
        'aktif',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'autocharge' => 'integer',
            'reccurent' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    /**
     * @return HasMany<TindakanPerUnit, $this>
     */
    public function tindakanPerUnit(): HasMany
    {
        return $this->hasMany(TindakanPerUnit::class, 'tindakan_id');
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
