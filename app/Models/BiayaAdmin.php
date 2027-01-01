<?php

namespace App\Models;

use Database\Factories\BiayaAdminFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BiayaAdmin extends Model
{
    /** @use HasFactory<BiayaAdminFactory> */
    use HasFactory;

    protected $table = 'biaya_admin';

    /** @var list<string> */
    protected $fillable = [
        'legacy_id',
        'biaya',
        'biaya_member',
        'max_bpjs',
        'biaya_admin_bpjs',
        'biaya_sesi_per_lab',
        'biaya_admin_lab',
        'biaya_racik_obat',
        'tarif_tanggal_merah',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'biaya' => 'decimal:2',
            'biaya_member' => 'decimal:2',
            'max_bpjs' => 'integer',
            'biaya_admin_bpjs' => 'decimal:2',
            'biaya_sesi_per_lab' => 'decimal:2',
            'biaya_admin_lab' => 'decimal:2',
            'biaya_racik_obat' => 'decimal:2',
            'tarif_tanggal_merah' => 'decimal:2',
        ];
    }
}
