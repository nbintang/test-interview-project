# Inventory Admin

Aplikasi web untuk mencatat produk, harga, dan stok per kategori. Dari halaman **Produk**, admin bisa mencari barang berdasarkan nama atau SKU, menyaring daftar berdasarkan kategori, dan melihat barang yang stoknya menipis.

Setiap produk masuk ke satu kategori. Untuk menghapus kategori yang masih terpakai, pindahkan atau hapus semua produknya terlebih dahulu.

## Demo lokal

Setelah [instalasi](#instalasi), buka [halaman login](http://127.0.0.1:8000/login) dan gunakan akun demo berikut.

| Email | Kata sandi |
| --- | --- |
| `admin@example.com` | `Admin123!` |

Pada database kosong, seeder membuat satu akun admin, lima kategori, dan 50 produk. Cari `ELK-001` untuk membuka **Mouse Nirkabel** di kategori **Elektronik**. Ubah stoknya menjadi 3, simpan, lalu muat ulang halaman. Status produk akan berubah menjadi **Menipis**.

| Stok | Status |
| --- | --- |
| 0 | Habis |
| 1–5 | Menipis |
| 6 atau lebih | Tersedia |

## Persyaratan

Aplikasi menggunakan Laravel 13, Blade, Tailwind CSS 4, dan MySQL. Versi berikut mengacu pada dependensi yang terkunci di `composer.lock` dan `package-lock.json`.

| Perangkat lunak | Persyaratan | Versi yang diuji |
| --- | --- | --- |
| PHP | 8.4.1 atau lebih baru dengan `pdo_mysql` untuk instalasi lengkap | 8.5.4 |
| Composer | 2.x | 2.9.5 |
| MySQL | 8.0 | 8.0.46 |
| Node.js | 22.12 atau lebih baru | 26.14.0 |
| npm | Mendukung `npm ci` | 11.21.3 |

## Instalasi

### 1. Siapkan proyek

Ganti `<URL_REPOSITORY>` dengan URL Git proyek.

```bash
git clone <URL_REPOSITORY> inventory-admin
cd inventory-admin
composer install
```

Untuk instalasi baru, salin `.env.example` ke `.env`. Pilih perintah sesuai terminal.

**Bash**

```bash
cp .env.example .env
```

**PowerShell**

```powershell
Copy-Item .env.example .env
```

### 2. Siapkan MySQL

Jalankan perintah berikut di klien MySQL.

```sql
CREATE DATABASE inventory_admin
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
```

Sesuaikan host dan port di `.env`, lalu isi `DB_USERNAME` dan `DB_PASSWORD` dengan kredensial akun MySQL yang memiliki akses ke database tersebut.

```dotenv
APP_ENV=local
APP_LOCALE=id
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory_admin
DB_USERNAME=
DB_PASSWORD=
```

### 3. Jalankan aplikasi

Buat kunci aplikasi sekali untuk instalasi baru. Jika proyek sudah memiliki `APP_KEY`, pertahankan kunci tersebut.

```bash
php artisan key:generate
```

Pastikan koneksi mengarah ke `inventory_admin`, lalu jalankan migrasi, isi data demo, dan kompilasi aset.

```bash
php artisan migrate --seed
npm ci
npm run build
php artisan serve  # atau  npm run dev
```

Buka alamat Laravel yang ditampilkan di terminal. Secara bawaan, aplikasi berjalan di [http://127.0.0.1:8000](http://127.0.0.1:8000).

Untuk pengembangan dengan pembaruan CSS dan JavaScript langsung, hentikan `php artisan serve` jika masih aktif, lalu jalankan `npm run dev`. Perintah ini menjalankan Laravel dan Vite sekaligus. Buka aplikasi di port `8000` dan tekan **Ctrl+C** untuk menghentikan keduanya.

Seeder demo hanya berjalan di lingkungan `local` dan `testing`. Jika tabel kategori atau produk sudah berisi data, seeder melewati pengisian inventaris. Akun yang sudah terdaftar tetap menggunakan kata sandi dan hak akses sebelumnya.

## Pengujian

Tes fitur menggunakan Pest dan database MySQL terpisah. Buat database kosong untuk pengujian.

```sql
CREATE DATABASE inventory_admin_test
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
```

Salin `.env.example` ke `.env.testing`. Isi koneksi MySQL dengan akun yang hanya memiliki akses ke database tes, lalu atur kedua variabel berikut.

```dotenv
APP_ENV=testing
DB_DATABASE=inventory_admin_test
```

Untuk konfigurasi tes baru, buat kunci dengan `php artisan key:generate --env=testing`. Bersihkan cache konfigurasi dan pastikan koneksi pengujian mengarah ke `inventory_admin_test` sebelum menjalankan migrasi.

```bash
php artisan config:clear
php artisan migrate --env=testing
php artisan test --compact
```

Tes fitur memeriksa nama database aktif sebelum membuka transaksi. Setelah setiap tes, perubahan data dibatalkan. Skenario pengujian mencakup akses admin, validasi SKU, perpindahan kategori, pencarian, paginasi, statistik dashboard, dan pengulangan seeder.

## Struktur data

```mermaid
erDiagram
    CATEGORIES ||--o{ PRODUCTS : memiliki
    CATEGORIES {
        bigint id PK
        varchar name UK
        text description
        timestamp created_at
        timestamp updated_at
    }
    PRODUCTS {
        bigint id PK
        bigint category_id FK
        varchar name
        varchar sku UK
        decimal price
        int stock
        text description
        timestamp created_at
        timestamp updated_at
    }
```

Harga disimpan dalam rupiah bulat dengan tipe `DECIMAL(12,0)`. SKU harus unik. Saat produk disimpan, aplikasi menghapus spasi di awal dan akhir SKU lalu mengubah hurufnya menjadi kapital. Misalnya, `elk-001` dan `ELK-001` dianggap sama.

## Alur aplikasi

Saat admin menyimpan produk, `POST /products` memeriksa sesi dan hak akses admin. `ProductRequest` memvalidasi input, lalu `ProductController` menyimpan data melalui model Eloquent. Setelah berhasil, aplikasi membuka halaman detail produk yang dirender dengan Blade.

| Fitur | Kode terkait | Cara memeriksa |
| --- | --- | --- |
| Akses admin | [Rute](routes/web.php), [sesi](app/Http/Controllers/Auth/AuthenticatedSessionController.php), [otorisasi](app/Providers/AppServiceProvider.php) | Buka `/dashboard` sebelum login dan setelah logout. |
| Produk | [Controller](app/Http/Controllers/ProductController.php), [validasi](app/Http/Requests/ProductRequest.php) | Tambah produk, pindahkan ke kategori lain, lalu muat ulang detailnya. |
| Kategori dan relasi | [Category](app/Models/Category.php), [Product](app/Models/Product.php), [migrasi](database/migrations) | Coba hapus kategori yang masih memiliki produk. |
| Dashboard | [DashboardController](app/Http/Controllers/DashboardController.php) | Ubah stok satu produk dan periksa total unit di dashboard. |
| Tampilan | [Blade](resources/views/products), [Tailwind CSS](resources/css/app.css) | Buka daftar produk, gunakan filter, lalu periksa label stok. |
| Data demo | [Seeder](database/seeders/DatabaseSeeder.php), [factory](database/factories) | Cari `ELK-001` setelah instalasi baru. |
| Pengujian | [Tes fitur](tests/Feature) | Jalankan `php artisan test --compact`. |

## Kendala umum

- **`could not find driver`** — Jalankan `php --ini` untuk menemukan konfigurasi PHP CLI. Aktifkan `pdo_mysql`, lalu periksa hasil `php -m`.
- **`Access denied` saat terhubung ke MySQL** — Periksa host, port, nama pengguna, kata sandi, dan izin akun pada database tujuan.
- **Aplikasi memakai database yang salah** — Periksa apakah `DB_URL` di terminal atau file konfigurasi mengesampingkan `DB_*`. Jalankan `php artisan config:clear` setelah mengubah konfigurasi.
- **`Vite manifest not found`** — Jalankan `npm ci` dan `npm run build` dari folder proyek. Vite mungkin memerlukan koneksi internet untuk mengunduh Instrument Sans dari Bunny Fonts. Setelah build, aplikasi menyajikan font dari aset lokal.

