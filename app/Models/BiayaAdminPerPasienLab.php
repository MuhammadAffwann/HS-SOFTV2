<?php

namespace App\Models;

use Database\Factories\BiayaAdminPerPasienLabFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BiayaAdminPerPasienLab extends Model
{
    /** @use HasFactory<BiayaAdminPerPasienLabFactory> */
    use HasFactory;

    protected $table = 'biayaadminperpasien_lab';

    /** @var list<string> */
    protected $fillable = [
        'legacy_id',
        'biayaadminperpasien_id',
        'pemeriksaan_lab_id',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'pemeriksaan_lab_id' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<BiayaAdminPerPasien, $this>
     */
    public function biayaAdminPerPasien(): BelongsTo
    {
        return $this->belongsTo(BiayaAdminPerPasien::class, 'biayaadminperpasien_id');
    }
}
