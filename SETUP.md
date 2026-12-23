# Setup Development Lokal

Panduan menjalankan project ini di device lokal.

## Kebutuhan

- PHP 8.2 atau 8.3 (dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `xml`, `curl`, `zip`)
- MySQL / MariaDB
- Composer
- Node.js + npm

## Database

Project ini memakai database MySQL dengan dua koneksi:

- `medify_rekrutmen` (koneksi utama, sesuai `DB_DATABASE` di `.env`)
- `medify_hospital` (koneksi `hospital`, dipakai command `artisan recreate-db`)

Untuk environment ini sudah disediakan instance MariaDB lokal yang berjalan di
port `3308` dengan data di `.localdb/` (tidak ikut ter-commit).

```bash
# jalankan / hentikan database lokal
./.localdb/start.sh
./.localdb/stop.sh
```

Jika memakai MySQL utama di port `3306`, cukup sesuaikan `DB_HOST`, `DB_PORT`,
`DB_USERNAME`, dan `DB_PASSWORD` pada `.env`.

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
```

## Menjalankan Aplikasi

```bash
./dev.sh
```

Script tersebut menyalakan database lokal lalu menjalankan web server di
`http://localhost:8000`.

Akun login yang tersedia:

| Email               | Password |
| ------------------- | -------- |
| `admin@medify.test` | `password` |

Setelah login, menu **Master Items** dapat diakses di `/master-items`
(daftar, pencarian, tambah, ubah, detail, dan hapus).
