<?php

namespace App\Models;

use Database\Factories\BiayaAdminPerPasienFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BiayaAdminPerPasien extends Model
{
    /** @use HasFactory<BiayaAdminPerPasienFactory> */
    use HasFactory;

    protected $table = 'biayaadminperpasien';

    /** @var list<string> */
    protected $fillable = [
        'legacy_id',
        'asuransi_id',
        'id_unit',
        'poli_id',
        'admin',
        'konsul',
        'bpjs',
        'plafon_obat',
        'plafon_abhp',
        'plafon_tindakan',
        'plafon_lab',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id_unit' => 'integer',
            'admin' => 'decimal:2',
            'konsul' => 'decimal:2',
            'bpjs' => 'decimal:2',
            'plafon_obat' => 'decimal:2',
            'plafon_abhp' => 'decimal:2',
            'plafon_tindakan' => 'decimal:2',
            'plafon_lab' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<Asuransi, $this>
     */
    public function asuransi(): BelongsTo
    {
        return $this->belongsTo(Asuransi::class, 'asuransi_id');
    }

    /**
     * @return BelongsTo<Poli, $this>
     */
    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class, 'poli_id');
    }

    /**
     * @return HasMany<BiayaAdminPerPasienLab, $this>
     */
    public function biayaAdminPerPasienLab(): HasMany
    {
        return $this->hasMany(BiayaAdminPerPasienLab::class, 'biayaadminperpasien_id');
    }
}
