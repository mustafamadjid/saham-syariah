# Saham Syariah API

Proyek ini adalah aplikasi Laravel untuk mengambil daftar saham syariah berdasarkan rasio utang terhadap aset. Endpoint utama akan mengembalikan data perusahaan yang memiliki status syariah dan nilai `total_debt / total_assets` kurang dari `0.45`.

## Teknologi

- PHP 8.3 atau lebih baru
- Laravel 13
- PostgreSQL
- Composer
- Node.js dan npm

## Fitur Utama

- Menyimpan data perusahaan pada tabel `companies`
- Menandai perusahaan sebagai saham syariah melalui kolom `is_sharia`
- Memfilter saham syariah dengan rasio utang terhadap aset di bawah 45%
- Menyediakan endpoint JSON untuk pengujian API

## Struktur Penting

- `routes/web.php`: definisi route endpoint API
- `app/Http/Controllers/ShariaStockController.php`: controller endpoint saham syariah
- `app/Services/ShariaStockService.php`: logic filter data saham syariah
- `app/Http/Resources/CompanyResource.php`: format response data perusahaan
- `database/migrations/2026_05_05_120152_create_companies_table.php`: struktur tabel perusahaan
- `database/seeders/CompanySeeder.php`: contoh data perusahaan untuk pengujian

## Prasyarat

Pastikan sudah terpasang:

```bash
php -v
composer -V
node -v
npm -v
psql --version
```

Versi PHP yang digunakan proyek ini adalah minimal `8.3`.

## Cara Instalasi

1. Clone repository atau masuk ke folder proyek:

```bash
cd saham-syariah
```

2. Install dependency PHP:

```bash
composer install
```

3. Install dependency JavaScript:

```bash
npm install
```

4. Salin file environment:

```bash
cp .env.example .env
```

Jika menggunakan Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

5. Generate application key:

```bash
php artisan key:generate
```

6. Buat database PostgreSQL.

Contoh nama database sesuai `.env.example`:

```sql
CREATE DATABASE saham_syariah;
```

7. Sesuaikan konfigurasi database di file `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=saham_syariah
DB_USERNAME=root
DB_PASSWORD=
```

Ubah `DB_USERNAME` dan `DB_PASSWORD` sesuai konfigurasi PostgreSQL lokal.

8. Jalankan migration:

```bash
php artisan migrate
```

9. Jalankan seeder data perusahaan:

```bash
php artisan db:seed --class=CompanySeeder
```

10. Build asset frontend:

```bash
npm run build
```

11. Jalankan server Laravel:

```bash
php artisan serve
```

Secara default aplikasi berjalan di:

```text
http://127.0.0.1:8000
```

## Cara Menjalankan Mode Development

Proyek ini juga menyediakan script development dari Composer:

```bash
composer run dev
```

Script tersebut akan menjalankan server Laravel, queue listener, dan Vite secara bersamaan.

## Endpoint Test

### Get Saham Syariah Berdasarkan Debt Ratio

Mengambil daftar perusahaan yang memenuhi kriteria:

- `is_sharia = true`
- `total_debt / total_assets < 0.45`

Endpoint:

```http
GET /api/sharia-stocks
```

URL lokal:

```text
http://127.0.0.1:8000/api/sharia-stocks
```

Contoh menggunakan `curl`:

```bash
curl http://127.0.0.1:8000/api/sharia-stocks
```

Contoh menggunakan PowerShell:

```powershell
Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/sharia-stocks" -Method GET
```

Contoh response sukses:

```json
{
  "message": "Sharia stocks data retrieved successfully",
  "data": [
    {
      "id": 1,
      "ticker": "TLKM",
      "company_name": "Telkom Indonesia (Persero) Tbk",
      "total_assets": "275000000000.00",
      "total_debt": "99000000000.00",
      "is_sharia": true
    },
    {
      "id": 4,
      "ticker": "KLBF",
      "company_name": "Kalbe Farma Tbk",
      "total_assets": "28000000000.00",
      "total_debt": "8400000000.00",
      "is_sharia": true
    }
  ]
}
```

Contoh response gagal:

```json
{
  "message": "Failed retrieving sharia stocks data"
}
```

Status code gagal:

```text
500 Internal Server Error
```

## Data Seeder

Seeder `CompanySeeder` berisi contoh data saham seperti:

- TLKM
- UNVR
- ICBP
- KLBF
- ANTM
- INDF
- MDKA
- SIDO
- PTBA
- ADRO

Endpoint hanya mengembalikan data dengan status `is_sharia = true` dan rasio utang terhadap aset kurang dari `0.45`.

## Menjalankan Test Laravel

Untuk menjalankan test bawaan Laravel:

```bash
php artisan test
```

Atau melalui Composer:

```bash
composer run test
```

## Troubleshooting

Jika endpoint mengembalikan data kosong:

- Pastikan sudah menjalankan migration
- Pastikan sudah menjalankan `php artisan db:seed --class=CompanySeeder`
- Pastikan tabel `companies` memiliki data
- Pastikan data memenuhi kondisi `is_sharia = true` dan `total_debt / total_assets < 0.45`

Jika terjadi error koneksi database:

- Periksa kembali nilai `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`
- Pastikan service PostgreSQL sedang berjalan
- Pastikan database `saham_syariah` sudah dibuat

Jika perubahan `.env` belum terbaca:

```bash
php artisan config:clear
php artisan cache:clear
```

## Ringkasan Alur Pengujian Cepat

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed --class=CompanySeeder
npm run build
php artisan serve
curl http://127.0.0.1:8000/api/sharia-stocks
```
