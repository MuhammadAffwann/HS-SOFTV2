<?php

namespace App\Models;

use Database\Factories\RujukanFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rujukan extends Model
{
    /** @use HasFactory<RujukanFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'rujukan';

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
     * @return HasMany<Perujuk, $this>
     */
    public function perujuk(): HasMany
    {
        return $this->hasMany(Perujuk::class, 'rujukan_id');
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
