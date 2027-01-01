<?php

namespace Tests\Feature;

use App\Models\Agama;
use App\Models\Asuransi;
use App\Models\Kecamatan;
use App\Models\Kota;
use App\Models\Negara;
use App\Models\PasienKelompok;
use App\Models\Pekerjaan;
use App\Models\Pendidikan;
use App\Models\Perujuk;
use App\Models\Poli;
use App\Models\Provinsi;
use App\Models\Ruangan;
use App\Models\Rujukan;
use App\Models\Service;
use App\Models\Shift;
use App\Models\TipeIgd;
use App\Models\Wilayah;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_tabel_master_data_bagian_2a_terbuat(): void
    {
        $tabel = [
            'negara',
            'provinsi',
            'kota',
            'kecamatan',
            'wilayah',
            'agama',
            'pekerjaan',
            'pendidikan',
            'poli',
            'ruangan',
            'service',
            'shift',
            'tipe_igd',
            'asuransi',
            'pasien_kelompok',
            'rujukan',
            'perujuk',
        ];

        foreach ($tabel as $namaTabel) {
            $this->assertTrue(Schema::hasTable($namaTabel), "Tabel {$namaTabel} seharusnya ada.");
            $this->assertTrue(Schema::hasColumn($namaTabel, 'legacy_id'), "Tabel {$namaTabel} seharusnya punya kolom legacy_id.");
            $this->assertTrue(Schema::hasColumn($namaTabel, 'created_at'), "Tabel {$namaTabel} seharusnya punya timestamps.");
        }
    }

    public function test_semua_factory_valid_dan_tersimpan_di_tabel_eksplicit(): void
    {
        $models = [
            'negara' => Negara::factory()->create(),
            'provinsi' => Provinsi::factory()->create(),
            'kota' => Kota::factory()->create(),
            'kecamatan' => Kecamatan::factory()->create(),
            'wilayah' => Wilayah::factory()->create(),
            'agama' => Agama::factory()->create(),
            'pekerjaan' => Pekerjaan::factory()->create(),
            'pendidikan' => Pendidikan::factory()->create(),
            'poli' => Poli::factory()->create(),
            'ruangan' => Ruangan::factory()->create(),
            'service' => Service::factory()->create(),
            'shift' => Shift::factory()->create(),
            'tipe_igd' => TipeIgd::factory()->create(),
            'asuransi' => Asuransi::factory()->create(),
            'pasien_kelompok' => PasienKelompok::factory()->create(),
            'rujukan' => Rujukan::factory()->create(),
            'perujuk' => Perujuk::factory()->create(),
        ];

        foreach ($models as $namaTabel => $model) {
            $this->assertSame($namaTabel, $model->getTable());
            $this->assertDatabaseHas($namaTabel, ['id' => $model->id]);
        }
    }

    public function test_relasi_hierarki_wilayah_dan_restrict_on_delete(): void
    {
        $negara = Negara::factory()->create(['nama' => 'Indonesia']);
        $provinsi = Provinsi::factory()->for($negara)->create(['nama' => 'Jawa Barat', 'id_administrative_code' => '01']);
        $kota = Kota::factory()->for($provinsi)->create(['nama' => 'Kabupaten Bekasi', 'id_administrative_code' => '0102']);
        $kecamatan = Kecamatan::factory()->for($kota)->create(['nama' => 'Cikarang Selatan', 'id_administrative_code' => '010203']);
        $wilayah = Wilayah::factory()->for($kecamatan)->create(['nama' => 'Cibatu', 'kode' => '17530', 'id_administrative_code' => '0102031001']);

        $this->assertSame('01', $provinsi->fresh()->id_administrative_code);
        $this->assertSame('0102', $kota->fresh()->id_administrative_code);
        $this->assertSame('010203', $kecamatan->fresh()->id_administrative_code);
        $this->assertSame('0102031001', $wilayah->fresh()->id_administrative_code);

        $this->assertTrue($wilayah->kecamatan->is($kecamatan));
        $this->assertTrue($kecamatan->kota->is($kota));
        $this->assertTrue($kota->provinsi->is($provinsi));
        $this->assertTrue($provinsi->negara->is($negara));

        $this->assertCount(1, $negara->provinsi);
        $this->assertCount(1, $provinsi->kota);
        $this->assertCount(1, $kota->kecamatan);
        $this->assertCount(1, $kecamatan->wilayah);

        $this->expectException(QueryException::class);
        $negara->delete();
    }

    public function test_relasi_parent_child_pada_poli_dan_asuransi(): void
    {
        $poliInduk = Poli::factory()->create([
            'parent_id' => null,
            'biaya_admin' => '25000.50',
        ]);
        $poliAnak = Poli::factory()->create([
            'parent_id' => $poliInduk->id,
        ]);

        $this->assertNull($poliInduk->parent);
        $this->assertTrue($poliAnak->parent->is($poliInduk));
        $this->assertCount(1, $poliInduk->children);
        $this->assertSame('25000.50', $poliInduk->fresh()->biaya_admin);

        $asuransiInduk = Asuransi::factory()->create([
            'parent_id' => null,
            'is_rates_of_holiday' => true,
        ]);
        $asuransiAnak = Asuransi::factory()->create([
            'parent_id' => $asuransiInduk->id,
        ]);

        $this->assertNull($asuransiInduk->parent);
        $this->assertTrue($asuransiAnak->parent->is($asuransiInduk));
        $this->assertCount(1, $asuransiInduk->children);
        $this->assertTrue($asuransiInduk->fresh()->is_rates_of_holiday);

        $this->expectException(QueryException::class);
        $poliInduk->forceDelete();
    }

    public function test_relasi_rujukan_dan_perujuk_dengan_restrict_on_delete(): void
    {
        $rujukan = Rujukan::factory()->create(['nama' => 'Puskesmas']);
        $perujuk = Perujuk::factory()->for($rujukan)->create(['nama' => 'Puskesmas Cikarang']);

        $this->assertTrue($perujuk->rujukan->is($rujukan));
        $this->assertCount(1, $rujukan->perujuk);

        $this->expectException(QueryException::class);
        $rujukan->forceDelete();
    }

    public function test_ruangan_memakai_pk_integer_dan_kode_unik(): void
    {
        $ruangan = Ruangan::factory()->create(['kode' => 'R-IGD-01']);

        $this->assertIsInt($ruangan->id);
        $this->assertSame('R-IGD-01', $ruangan->kode);

        $this->expectException(QueryException::class);
        Ruangan::factory()->create(['kode' => 'R-IGD-01']);
    }

    public function test_kolom_uang_decimal_dan_scope_aktif_serta_soft_delete(): void
    {
        $service = Service::factory()->create(['harga' => '150000.75']);
        $tipeIgd = TipeIgd::factory()->create(['harga' => '75000.25', 'jumlah_bed' => 6]);

        $this->assertSame('150000.75', $service->fresh()->harga);
        $this->assertSame('75000.25', $tipeIgd->fresh()->harga);
        $this->assertSame(6, $tipeIgd->fresh()->jumlah_bed);

        $agamaAktif = Agama::factory()->create(['aktif' => true]);
        $agamaNonaktif = Agama::factory()->nonaktif()->create();

        $this->assertCount(1, Agama::aktif()->get());
        $this->assertTrue(Agama::aktif()->first()->is($agamaAktif));

        $agamaNonaktif->delete();
        $this->assertSoftDeleted('agama', ['id' => $agamaNonaktif->id]);
    }

    public function test_legacy_id_unik_jika_diisi_dan_boleh_beberapa_null(): void
    {
        Negara::factory()->create(['legacy_id' => null]);
        Negara::factory()->create(['legacy_id' => null]);
        Negara::factory()->create(['legacy_id' => 101]);

        $this->assertDatabaseCount('negara', 3);

        $this->expectException(QueryException::class);
        Negara::factory()->create(['legacy_id' => 101]);
    }
}
