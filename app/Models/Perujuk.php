<?php

namespace App\Models;

use Database\Factories\PerujukFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Perujuk extends Model
{
    /** @use HasFactory<PerujukFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'perujuk';

    /** @var list<string> */
    protected $fillable = [
        'legacy_id',
        'rujukan_id',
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
     * @return BelongsTo<Rujukan, $this>
     */
    public function rujukan(): BelongsTo
    {
        return $this->belongsTo(Rujukan::class, 'rujukan_id');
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
