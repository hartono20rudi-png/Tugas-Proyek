# SIPAPD - PHP 8.2 + MySQL

Aplikasi Sistem Pengelolaan Permintaan Pengembangan Aplikasi Perangkat Daerah.

## Persyaratan
- PHP 8.2 atau lebih baru
- Apache dan MySQL/MariaDB (XAMPP/Laragon)
- Ekstensi PHP `pdo_mysql`
- Folder `config` dapat ditulis saat instalasi agar konfigurasi database tersimpan
- Folder `uploads` dapat ditulis agar lampiran dapat disimpan

## Instalasi otomatis di XAMPP
1. Ekstrak folder `SIPAPD-Native-PHP` ke `C:\xampp\htdocs\sipapd`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka `http://localhost/sipapd/install.php`.
4. Isi koneksi database. Default XAMPP biasanya:
   - Host: `localhost`
   - Database: `sipapd`
   - Username: `root`
   - Password: kosong
5. Klik **Pasang Database & Buat Login**.
6. Setelah muncul pesan instalasi berhasil, klik **Masuk ke SIPAPD** atau buka `http://localhost/sipapd/login.php`.

Installer membuat database, tabel, data unit contoh, dan akun awal. Tidak perlu import SQL secara manual. Jika nama folder bukan `sipapd`, gunakan alamat sesuai nama folder.

## Akun login awal
Semua akun demo menggunakan password `password`.

| Peran | Email | Password |
|---|---|---|
| Admin | admin@sipapd.local | password |
| Developer | developer@sipapd.local | password |
| Operator | operator@sipapd.local | password |

**Penting:** Setelah login, gunakan menu **Ubah Password** untuk mengganti password akun demo sebelum aplikasi dipakai di jaringan publik. Setelah instalasi berhasil, hapus `install.php` dari server atau batasi aksesnya. Jangan hapus `config/installed.lock` karena file tersebut mengunci installer.

## Jika tidak bisa login
- Pastikan proses instalasi menampilkan pesan berhasil.
- Pastikan database `sipapd` sudah muncul di phpMyAdmin dan tabel `users` berisi tiga akun demo.
- Ketik email dan password persis seperti tabel akun login.
- Pastikan akun `aktif` bernilai `1`.
- Jika muncul error koneksi database, periksa `config/config.php`, nama database, username, password, dan ekstensi `pdo_mysql`.
- Jika muncul halaman kosong, aktifkan pencatatan error PHP di lingkungan lokal dan periksa log Apache/PHP.

## Peran dan alur
- **Operator:** membuat dan memantau permintaan untuk unitnya.
- **Admin:** memverifikasi, menolak, menyetujui, menentukan prioritas, dan menugaskan developer; juga menambah pengguna.
- **Developer:** melihat permintaan yang ditugaskan, mencatat progres, dan menyelesaikan pekerjaan.

## Catatan keamanan
Paket ini merupakan aplikasi dasar dan belum diaudit untuk produksi. Gunakan HTTPS, ganti seluruh password demo, lakukan backup rutin, batasi percobaan login, dan uji keamanan sebelum dipasang di server publik.


## 4.2 Format respons API

Seluruh endpoint API mengembalikan JSON dengan struktur seragam. Contoh respons berhasil:

```json
{
  "success": true,
  "message": "Data permintaan berhasil diambil",
  "data": [
    {
      "id": 12,
      "nomor": "REQ-2026-0012",
      "judul": "Aplikasi antrean layanan kecamatan",
      "jenis": "aplikasi_baru",
      "status": "diverifikasi",
      "prioritas": "tinggi",
      "perangkat_daerah": "Kecamatan Contoh",
      "target_tanggal": "2027-02-01",
      "updated_at": "2026-12-09T09:15:00+07:00"
    }
  ],
  "meta": { "page": 1, "per_page": 10, "total": 1 }
}
```

Respons galat menggunakan `success: false`, pesan yang jelas, serta kode HTTP berikut:

| Kode HTTP | Penggunaan |
|---|---|
| 200 | Permintaan berhasil |
| 401 | Token tidak ada, salah, kedaluwarsa; atau login gagal |
| 403 | Token sah tetapi tidak berhak mengakses data |
| 404 | Data atau endpoint tidak ditemukan |
| 422 | Validasi input gagal; rincian validasi tersedia pada properti `errors` per field |
| 500 | Galat server; stack trace tidak dikirim ke klien |

### Autentikasi dan endpoint

- `POST /api/login` menerima JSON `{"email":"operator@sipapd.local","password":"password"}` dan mengembalikan token Bearer yang berlaku 12 jam.
- `POST /api/logout` mencabut token aktif.
- `GET /api/permintaan?page=1&per_page=10` mengambil daftar permintaan sesuai hak akses.
- `GET /api/permintaan/{id}` mengambil satu permintaan.
- Endpoint data memerlukan header `Authorization: Bearer <token>`.
- Admin dapat melihat seluruh permintaan. Operator hanya melihat permintaan milik perangkat daerahnya. Developer hanya melihat permintaan yang ditugaskan kepadanya.
- Jika operator meminta `/api/permintaan/{id}` milik perangkat daerah lain, API mengembalikan HTTP `403`, bukan data permintaan tersebut.

Token disimpan dalam bentuk hash SHA-256 pada tabel `api_tokens`; token mentah hanya dikirim saat login. Untuk database baru, tabel dan kolom API dibuat otomatis dari `database/sipapd.sql`. Untuk database lama, jalankan `database/migration_api.sql` satu kali. Jika kolom `target_tanggal` sudah ada, hapus/lewati baris `ALTER TABLE` sebelum menjalankan migrasi.

### Contoh pemanggilan

```bash
curl -X POST http://localhost/sipapd/api/login \\
  -H "Content-Type: application/json" \\
  -d '{"email":"operator@sipapd.local","password":"password"}'

curl http://localhost/sipapd/api/permintaan?page=1&per_page=10 \\
  -H "Authorization: Bearer TOKEN_HASIL_LOGIN"
```
