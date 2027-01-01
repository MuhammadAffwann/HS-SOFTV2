# Konteks proyek HS-SOFT V2

## Stack
Laravel 13, PHP 8.4, MySQL (database hs_soft), Breeze (Blade + Tailwind), Spatie Laravel-Permission, Laragon di Windows. Tes memakai SQLite in-memory.

## Tujuan
Menggantikan sistem lama (modul: pendaftaran, antrian, rekam medis, kasir, farmasi, inventori, rawat inap, laporan, integrasi BPJS dan SatuSehat) secara bertahap, bukan sekaligus.

## Fase
1 fondasi (selesai: login, role, permission, tes). 2 master data (sedang berjalan).
3 pendaftaran dan antrian. 4 pemeriksaan/rekam medis. 5 kasir. 6 farmasi dan inventori.
7 laporan. 8 integrasi BPJS/SatuSehat (lewat queue + retry). 9 rawat inap. 10 AI (opsional, ditunda).
Kerjakan hanya fase yang diminta.

## Aturan kerja
- Ini data kesehatan pasien (UU PDP). Jangan pernah commit .env, file .sql, dump, atau data pasien.
- Jangan jalankan migrate:fresh atau perintah yang menghapus data tanpa konfirmasi pemilik.
- Jangan ubah .env. Jangan instal package baru tanpa izin.
- Tidak ada registrasi publik. Akses dijaga permission (Spatie), bukan cek role di view.
- Tidak ada raw SQL tanpa binding. Validasi lewat Form Request.
- Setiap perubahan harus punya tes, dan php artisan test harus lulus.
- Kerjakan di branch terpisah, bukan langsung di dev.
- Jangan menebak arti kolom atau kode angka dari sistem lama. Tandai sebagai "belum jelas".

## Konvensi data
- Nama tabel memakai nama lama (bahasa Indonesia), dengan $table eksplisit di model.
- Tabel hasil migrasi punya kolom legacy_id (ID di sistem lama).
- Uang: decimal(15,2). NIK dan nomor asuransi: string. Semua tabel InnoDB utf8mb4.
- Relasi memakai foreign key. Kode angka yang artinya terdokumentasi dijadikan PHP enum.

## Sistem lama
- Struktur lama (192 tabel) dirujuk dari file di luar repo. Hanya struktur, tanpa data.
- Kredensial di tabel lama (BPJS, SatuSehat, password) tidak diimpor.
- Tabel logs, ci_sessions, forgot_password tidak dimigrasi.

## Role
admin, pendaftaran, dokter, perawat, kasir, apoteker, manajemen (lihat RoleSeeder).
