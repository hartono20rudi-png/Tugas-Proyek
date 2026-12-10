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
