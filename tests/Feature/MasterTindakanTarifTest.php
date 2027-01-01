<?php

namespace Tests\Feature;

use App\Models\Asuransi;
use App\Models\BiayaAdmin;
use App\Models\BiayaAdminPerPasien;
use App\Models\BiayaAdminPerPasienLab;
use App\Models\BiayaRacikPerAsuransi;
use App\Models\JenisPajak;
use App\Models\KelompokTarifApotik;
use App\Models\KelompokTarifProduk;
use App\Models\KomponenTarif;
use App\Models\PasienKelompok;
use App\Models\Poli;
use App\Models\Promo;
use App\Models\Rujukan;
use App\Models\Tarif;
use App\Models\Tindakan;
use App\Models\TindakanPerUnit;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MasterTindakanTarifTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_tabel_master_tindakan_dan_tarif_terbuat(): void
    {
        $tabel = [
            'tindakan',
            'tindakanperunit',
            'tarif',
            'komponen_tarif',
            'kelompok_tarif_apotik',
            'kelompok_tarif_produk',
            'jenis_pajak',
            'biaya_admin',
            'biayaadminperpasien',
            'biayaadminperpasien_lab',
            'biaya_racik_per_asuransi',
            'promo',
        ];

        foreach ($tabel as $namaTabel) {
            $this->assertTrue(Schema::hasTable($namaTabel), "Tabel {$namaTabel} seharusnya ada.");
            $this->assertTrue(Schema::hasColumn($namaTabel, 'legacy_id'), "Tabel {$namaTabel} seharusnya punya kolom legacy_id.");
            $this->assertTrue(Schema::hasColumn($namaTabel, 'created_at'), "Tabel {$namaTabel} seharusnya punya timestamps.");
        }
    }

    public function test_semua_factory_2b_valid_dan_tersimpan_di_tabel_eksplisit(): void
    {
        $models = [
            'tindakan' => Tindakan::factory()->create(),
            'tindakanperunit' => TindakanPerUnit::factory()->create(),
            'tarif' => Tarif::factory()->create(),
            'komponen_tarif' => KomponenTarif::factory()->create(),
            'kelompok_tarif_apotik' => KelompokTarifApotik::factory()->create(),
            'kelompok_tarif_produk' => KelompokTarifProduk::factory()->create(),
            'jenis_pajak' => JenisPajak::factory()->create(),
            'biaya_admin' => BiayaAdmin::factory()->create(),
            'biayaadminperpasien' => BiayaAdminPerPasien::factory()->create(),
            'biayaadminperpasien_lab' => BiayaAdminPerPasienLab::factory()->create(),
            'biaya_racik_per_asuransi' => BiayaRacikPerAsuransi::factory()->create(),
            'promo' => Promo::factory()->create(),
        ];

        foreach ($models as $namaTabel => $model) {
            $this->assertSame($namaTabel, $model->getTable());
            $this->assertDatabaseHas($namaTabel, ['id' => $model->id]);
        }
    }

    public function test_tindakan_kode_unik_serta_scope_aktif_dan_soft_delete(): void
    {
        $tindakanAktif = Tindakan::factory()->create(['kode' => 'TDK-0001', 'aktif' => true]);
        $tindakanNonaktif = Tindakan::factory()->nonaktif()->create(['kode' => 'TDK-0002']);

        $this->assertCount(1, Tindakan::aktif()->get());
        $this->assertTrue(Tindakan::aktif()->first()->is($tindakanAktif));

        $tindakanNonaktif->delete();
        $this->assertSoftDeleted('tindakan', ['id' => $tindakanNonaktif->id]);

        $this->expectException(QueryException::class);
        Tindakan::factory()->create(['kode' => 'TDK-0001']);
    }

    public function test_tindakanperunit_relasi_fk_decimal_dan_index_gabungan(): void
    {
        $tindakan = Tindakan::factory()->create();
        $poli = Poli::factory()->create();

        $tpu = TindakanPerUnit::factory()->create([
            'tindakan_id' => $tindakan->id,
            'id_unit' => 1,
            'poli_id' => $poli->id,
            'tarif' => '125000.50',
            'tarif_perawat' => '25000.25',
            'fee_hs' => '15000.00',
        ]);

        $this->assertIsInt($tpu->id);
        $this->assertTrue($tpu->tindakan->is($tindakan));
        $this->assertTrue($tpu->poli->is($poli));
        $this->assertSame('125000.50', $tpu->fresh()->tarif);
        $this->assertSame('25000.25', $tpu->fresh()->tarif_perawat);
        $this->assertSame('15000.00', $tpu->fresh()->fee_hs);

        $this->assertTrue(Schema::hasIndex('tindakanperunit', 'tindakanperunit_tindakan_unit_poli_index'));

        $duplikat = TindakanPerUnit::factory()->create([
            'tindakan_id' => $tindakan->id,
            'id_unit' => 1,
            'poli_id' => $poli->id,
        ]);

        $this->assertDatabaseHas('tindakanperunit', ['id' => $duplikat->id]);
    }

    public function test_tindakanperunit_restrict_on_delete_terhadap_tindakan(): void
    {
        $tindakan = Tindakan::factory()->create();
        TindakanPerUnit::factory()->for($tindakan)->create();

        $this->expectException(QueryException::class);
        $tindakan->forceDelete();
    }

    public function test_tarif_relasi_fk_decimal_dan_index_gabungan(): void
    {
        $kelompok = PasienKelompok::factory()->create();
        $rujukan = Rujukan::factory()->create();

        $tarif = Tarif::factory()->create([
            'id_unit' => 1,
            'id_produk' => 42,
            'pasien_kelompok_id' => $kelompok->id,
            'rujukan_id' => $rujukan->id,
            'harga' => '350000.75',
        ]);

        $this->assertTrue($tarif->pasienKelompok->is($kelompok));
        $this->assertTrue($tarif->rujukan->is($rujukan));
        $this->assertSame('350000.75', $tarif->fresh()->harga);

        $this->assertTrue(Schema::hasIndex('tarif', 'tarif_unit_produk_kelompok_rujukan_index'));

        $duplikat = Tarif::factory()->create([
            'id_unit' => 1,
            'id_produk' => 42,
            'pasien_kelompok_id' => $kelompok->id,
            'rujukan_id' => $rujukan->id,
        ]);

        $this->assertDatabaseHas('tarif', ['id' => $duplikat->id]);
    }

    public function test_biaya_admin_dan_biayaadminperpasien_menyimpan_uang_sebagai_decimal(): void
    {
        $biayaAdmin = BiayaAdmin::factory()->create([
            'biaya' => '15000.00',
            'biaya_member' => '10000.50',
            'biaya_admin_bpjs' => '0.00',
            'biaya_sesi_per_lab' => '25000.00',
            'biaya_admin_lab' => '5000.00',
            'biaya_racik_obat' => '7500.25',
            'tarif_tanggal_merah' => '20000.00',
        ]);

        $this->assertSame('10000.50', $biayaAdmin->fresh()->biaya_member);
        $this->assertSame('7500.25', $biayaAdmin->fresh()->biaya_racik_obat);

        $asuransi = Asuransi::factory()->create();
        $poli = Poli::factory()->create();

        $bap = BiayaAdminPerPasien::factory()->create([
            'asuransi_id' => $asuransi->id,
            'poli_id' => $poli->id,
            'admin' => '12500.50',
            'konsul' => '75000.00',
            'bpjs' => '5000.00',
            'plafon_obat' => '200000.00',
            'plafon_abhp' => '150000.00',
            'plafon_tindakan' => '500000.00',
            'plafon_lab' => '300000.75',
        ]);

        $bapLab = BiayaAdminPerPasienLab::factory()->for($bap, 'biayaAdminPerPasien')->create([
            'pemeriksaan_lab_id' => 10,
        ]);

        $this->assertTrue($bap->asuransi->is($asuransi));
        $this->assertTrue($bap->poli->is($poli));
        $this->assertSame('12500.50', $bap->fresh()->admin);
        $this->assertSame('300000.75', $bap->fresh()->plafon_lab);
        $this->assertTrue($bapLab->biayaAdminPerPasien->is($bap));
        $this->assertCount(1, $bap->biayaAdminPerPasienLab);

        $this->expectException(QueryException::class);
        $bap->delete();
    }

    public function test_biaya_racik_per_asuransi_mendukung_pasien_umum_dan_fk_asuransi(): void
    {
        $umum = BiayaRacikPerAsuransi::factory()->umum()->create(['harga' => '5000.50']);
        $asuransi = Asuransi::factory()->create();
        $asuransiRacik = BiayaRacikPerAsuransi::factory()->for($asuransi)->create(['harga' => '7500.00']);

        $this->assertNull($umum->asuransi_id);
        $this->assertSame('5000.50', $umum->fresh()->harga);
        $this->assertTrue($asuransiRacik->asuransi->is($asuransi));
        $this->assertSame('7500.00', $asuransiRacik->fresh()->harga);

        $this->expectException(QueryException::class);
        $asuransi->forceDelete();
    }

    public function test_jenis_pajak_dan_promo_scope_aktif_dan_soft_delete(): void
    {
        $pajak = JenisPajak::factory()->create(['persen_pajak' => '11.00', 'aktif' => true]);
        $pajakNonaktif = JenisPajak::factory()->nonaktif()->create();

        $this->assertSame('11.00', $pajak->fresh()->persen_pajak);
        $this->assertCount(1, JenisPajak::aktif()->get());

        $pajakNonaktif->delete();
        $this->assertSoftDeleted('jenis_pajak', ['id' => $pajakNonaktif->id]);

        $promo = Promo::factory()->create(['aktif' => true]);
        $promoNonaktif = Promo::factory()->nonaktif()->create();

        $this->assertCount(1, Promo::aktif()->get());
        $this->assertTrue(Promo::aktif()->first()->is($promo));

        $promoNonaktif->delete();
        $this->assertSoftDeleted('promo', ['id' => $promoNonaktif->id]);
    }
}
