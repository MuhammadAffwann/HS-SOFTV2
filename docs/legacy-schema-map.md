# Peta Skema HS-SOFT Lama → V2

Sumber: `hs-schema.sql` (struktur saja, 192 tabel, MariaDB 10.11). Angka "baris" = nilai AUTO_INCREMENT (perkiraan kasar).

## 1. Ringkasan temuan

| Temuan | Detail | Tindakan di V2 |
|---|---|---|
| Foreign key | Hanya 2 dari 192 tabel | Semua relasi dibuat FK baru; data yatim harus dibersihkan saat impor |
| Mesin | 102 MyISAM, 90 InnoDB | Semua InnoDB |
| Charset | 143 latin1, 6 utf8mb3, 43 utf8mb4 | Semua utf8mb4; cek nama berkarakter aneh saat impor |
| Uang | 53 kolom `double`/`float`; `biayaadminperpasien` menyimpan uang sebagai `varchar` | `DECIMAL(15,2)` |
| Identitas | `pasien.nik` bertipe `text`; `no_asuransi` bertipe `double` (nol di depan hilang) | `string` |
| Tanpa PK | 16 tabel (mis. `dokterperunit`, `tindakanperunit`, `role_access`, `medrec_pemeriksaan_diagnosa`) | PK baru atau composite key |
| Tanggal | `kandungan_obat.updated_at` default `0000-00-00` | NULL |
| Tipe ID | `ruangan.id` dan `jadwaldokter.id_ruangan` bertipe `varchar` | Integer |
| Kolom `id_kecamatan` di `pasien` bertipe `int(1)` | Terlalu kecil | `unsignedBigInteger` |

## 2. Data rahasia di dalam tabel (jangan diimpor)

- `bpjs_pcare`: password PCare, consumer secret, user key, password WS FKTP
- `satusehat_config`: client_id dan client_secret
- `users.password`, `dokter.password`: md5 atau hash lama
- `forgot_password.token`
- `users.pin_number`, `users.pin_hash_number`

Anggap semuanya sudah bocor, jadi putar (rotate) kredensialnya. Di V2 simpan di `.env` atau penyimpanan terenkripsi. Pengguna login ulang dengan password baru.

## 3. Peta tabel per domain

| Domain | Tabel | Fase |
|---|---|---|
| Akses/RBAC | users, role, access, role_access, role_group_access, role_group_menu(+_board), group_menu(+_board), menu(+_board), sub_menu(+_board), users_group_detail | Diganti Spatie (sudah ada). Impor hanya `users` (tanpa password). |
| Wilayah | negara, provinsi, kota, kecamatan, wilayah | 2 |
| Demografi | agama, pekerjaan, pendidikan | 2 |
| Pasien | pasien, pasien_member, pasien_obat_alergi, pasien_kandungan_obat_alergi, pasien_kelompok, general_consent | 2 |
| Tenaga medis | dokter, dokterpendidikan, dokterperunit, jadwaldokter, jadwalperawat, jasmed_dokter, jasmed_dokter_tindakan, shift, holiday | 2 (master), 5 (jasmed) |
| Poli/unit/tarif | poli, ruangan, service, tipe_igd, tindakan, tindakanperunit, tarif, komponen_tarif, kelompok_tarif_*, biaya_admin, biayaadminperpasien(+_lab), biaya_racik_per_asuransi, jenis_pajak, promo, asuransi, perujuk, rs_rujukan, rujukan* | 2 |
| Pendaftaran | pendaftaran, pendaftaran_bpjs/igd/kamar_mayat/lab/radiologi/rwi/apotek, antrian, target_kunjungan | 3 |
| Klinis | ~30 tabel `medrec_*`, penyakit (ICD), normal_value_*, pemeriksaan_lab*, jenis_radiologi, sbar, medicine_*, obs_inpatient_referral_log, rekapitulasi_penyakit_*, survey, survey_rwi | 4 |
| Rawat inap | kamar, kamar_bed, kamar_per_service | 9 |
| Kasir | kasir, kasir_detail, kasir_session, cashier_session, cashier_session_users, piutang, pembayaran_apotek/inventory | 5 |
| Farmasi | obat*, kandungan_obat*, pembelian/penerimaan/po/retur/stockopname/pengirimandarigudang_apotek + rel_*, satuan_* | 6 |
| Inventori | barang, bidangbarang, kelompokbarang, inventori_*, abhpperunit, pembelian/penerimaan/po/retur/stockopname_inventory, vendor | 6 |
| Integrasi | bpjs_kapitasi, bpjs_pcare, bpjs_quota, satusehat_config, satusehat_ruangan, satusehat_ruangan_pemeriksaan, satusehat_token_log | 8 |
| Dokumen/arsip | docs_*, rel_docs_items_lends, label_dokumen* | Belakangan |
| Teknis | ci_sessions, forgot_password, logs, system_logs, advertisements, ticker, csr_item | Tidak dimigrasi (logs diarsip) |

## 4. Skala data (perkiraan baris)

| Tabel | Baris |
|---|---|
| logs | 6.076.577 (arsip, jangan migrasi) |
| kasir_detail | 2.622.070 |
| kasir | 687.519 |
| medrec_pemeriksaan | 631.151 (79 kolom) |
| pendaftaran_apotek | 610.951 |
| pendaftaran | 558.731 |
| medrec_pemeriksaan_tindakan | 514.202 |
| pasien | 359.804 |
| satusehat_token_log | 212.943 (buang) |
| master (dokter 156, poli 46, tindakan 400, obat 1.352, asuransi 58, users 444) | kecil |

Impor harus pakai chunk dan `insert` massal. Jangan pakai Eloquent satu per satu.

## 5. Arti kode angka (dari komentar kolom)

- `jenis_pendaftaran` / `jenis_perawatan`: 1 Rawat Jalan, 2 IGD, 3 Rawat Inap, 4 Apotek, 5 Lab, 6 Radiologi
- `pendaftaran.status_periksa`: 1 belum diperiksa, 2 sudah diperiksa, 3 diperiksa sementara, 4 batal
- `pendaftaran.kunjungan`: 1 baru, 2 lama
- `pendaftaran.tipe_pendaftaran`: 0 langsung, 1 telepon, 2 WhatsApp, 3 Google Form, 4 lainnya
- `pendaftaran_rwi.status`: 0 belum di-ACC, 1 dirawat, 2 pulang, 3 bayar di kasir, 4 kamar dibersihkan, 5 batal
- `pendaftaran_rwi.admission_status`: 1 menunggu, 2 disetujui, 3 selesai, 4 dibatalkan, 5 bukan rawat inap
- `pendaftaran_igd.status`: 1 dalam perawatan, 2 check out
- `kamar.tipe`: 1 rawat inap, 2 IGD, 3 kamar mayat, 4 ICU
- `jadwaldokter.unit`: 1 RWJ, 2 IGD, 3 RWI; `hari`: 1 sampai 7 = Senin sampai Minggu
- `kasir.status`: 0 belum dibayar, 1 sudah; `status_piutang`: 0 lunas, 1 utang
- `kasir_detail.jenis_pembayaran`: 0 lain-lain, 1 dokter, 2 obat, 3 kamar RI/hari, 4 kamar IGD/hari, 5 kamar mayat/hari, 6 ABHP, 7 lab, 8 tindakan tambahan
- `kasir_session.unit_kasir`: 1 utama/RJ, 4 apotek, 5 lab, 6 radiologi; `status`: 0 buka, 1 tutup
- Master umum: `status` 0 aktif, 1 dihapus (soft delete)
- `pasien.channel_sumber`: 0 Facebook, 1 Google, 2 Instagram, 3 TV, 4 berita, 5 teman/keluarga, 6 melihat langsung, 7 lain-lain

Semua kode ini dijadikan PHP enum di V2. Jangan ada angka ajaib di kode.

## 6. Rencana Fase 2 (urutan migration)

1. Master wilayah dan demografi: negara, provinsi, kota, kecamatan, agama, pekerjaan, pendidikan
2. Master organisasi: poli, ruangan, service, shift, asuransi, pasien_kelompok, perujuk
3. Master tarif: tindakan, tindakan per unit, tarif, komponen tarif, jenis pajak
4. Tenaga medis: dokter (tanpa username/password), kaitkan ke `users` lewat `id_user`
5. Pasien: pasien, pasien_member, alergi
6. Perintah impor `hs:impor-lama {tabel}`: koneksi kedua ke `hs_soft_lama`, chunk, laporan baris yatim

## 7. Keputusan desain (default, menunggu konfirmasi)

- Nama tabel tetap berbahasa Indonesia (`pasien`, `dokter`, `poli`), dengan `$table` eksplisit di model
- ID lama dipertahankan agar mudah ditelusuri dan relasi tetap valid
- FK dibuat di migration; data yatim dilaporkan, bukan dibuang diam-diam
- Uang `DECIMAL`, NIK dan nomor asuransi `string`
- `logs`, `ci_sessions`, `forgot_password`, `satusehat_token_log` dan tabel kredensial tidak diimpor
- File yang ikut dimigrasi: tanda tangan `general_consent`, `docs_items_files`, gambar `kamar.path`, foto profil `users`
- HS-AI tetap mati sampai ada persetujuan pasien dan tinjauan UU PDP
