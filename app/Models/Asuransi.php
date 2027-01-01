<?php

namespace App\Models;

use Database\Factories\AsuransiFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asuransi extends Model
{
    /** @use HasFactory<AsuransiFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'asuransi';

    /** @var list<string> */
    protected $fillable = [
        'legacy_id',
        'parent_id',
        'nama',
        'disc_obat',
        'is_rates_of_holiday',
        'aktif',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'disc_obat' => 'integer',
            'is_rates_of_holiday' => 'boolean',
            'aktif' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<self, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /**
     * @return HasMany<self, $this>
     */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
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
