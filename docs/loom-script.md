# Demo Inventory Admin dari instalasi sampai logout

Durasi video sekitar 7 menit 50 detik. Gunakan PowerShell untuk perintah proyek dan klien MySQL untuk SQL. Jeda rekaman selama proses unduh, lalu lanjutkan saat hasil perintah terlihat.

## 00:00–00:40 — Clone dan instal dependensi PHP

**Layar** — Buka halaman repositori, salin URL HTTPS dari menu **Code**, lalu buka PowerShell di folder induk proyek. Ganti `<URL_REPOSITORY>` dengan alamat yang disalin.

```powershell
git clone <URL_REPOSITORY> inventory-admin
cd inventory-admin
composer install
```

> Halo, saya Bintang. Saya akan menunjukkan cara menjalankan Inventory Admin dari awal, lalu mencoba mencatat satu produk sampai menghapusnya. Saya mulai dengan mengambil kode dari Git. Setelah masuk ke folder proyek, saya jalankan Composer untuk memasang Laravel dan paket PHP sesuai versi di lockfile.

**Tunjukkan** folder proyek berisi `artisan`, `composer.lock`, dan `vendor` setelah instalasi selesai.

## 00:40–01:35 — Siapkan Laravel dan MySQL

**Layar** — Di folder hasil clone yang baru, buat file konfigurasi lokal.

```powershell
Copy-Item .env.example .env
```

Buka klien MySQL pada server demo. Jika database sudah tersedia dan kosong, langsung pilih database tersebut.

```sql
CREATE DATABASE inventory_admin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE inventory_admin;
SELECT DATABASE(), VERSION();
```

Tampilkan bagian konfigurasi database di `.env.example`. Jeda rekaman untuk mengisi `.env` sesuai koneksi MySQL lokal. Cek `APP_ENV=local`, `APP_LOCALE=id`, `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE=inventory_admin`, `DB_USERNAME`, dan `DB_PASSWORD`. Tutup file sebelum melanjutkan rekaman.

```powershell
php artisan key:generate
```

> Saya pakai file contoh dari proyek sebagai dasar konfigurasi lokal. Di MySQL saya siapkan database kosong bernama inventory_admin. Host, port, dan akun MySQL saya sesuaikan dengan komputer ini. Karena ini instalasi baru, saya buat kunci aplikasi sekali lewat Artisan.

**Tunjukkan** nama database, versi MySQL, dan pesan bahwa kunci aplikasi berhasil dibuat.

## 01:35–02:20 — Jalankan migrasi dan isi data dummy

**Layar** — Pastikan koneksi Laravel mengarah ke database demo yang baru disiapkan. Jalankan kedua perintah secara terpisah agar hasil tiap tahap terlihat.

```powershell
php artisan migrate
php artisan db:seed
```

Buka `database/seeders/DatabaseSeeder.php`, lalu kembali ke klien MySQL dan jalankan kueri berikut pada database demo.

```sql
SELECT COUNT(*) AS jumlah_kategori FROM categories;
SELECT COUNT(*) AS jumlah_produk, SUM(stock) AS total_stok FROM products;
```

> Migrasi membuat tabel dan relasinya. Satu kategori bisa punya banyak produk. Setiap produk menyimpan ID kategori yang dipilih. Setelah struktur tabel siap, saya jalankan seeder untuk membuat akun admin dan mengisi contoh inventaris. Di sini kita bisa lihat jumlah produk dan total unit stoknya. Nanti kita cocokkan dengan dashboard.

**Tunjukkan** 5 kategori dan 50 produk. Catat total stok untuk dibandingkan di akhir demo.

## 02:20–02:50 — Siapkan tampilan dan jalankan server

**Layar** — Kembali ke PowerShell.

```powershell
npm ci
npm run build
php artisan serve
```

> Berikutnya saya pasang dependensi frontend dari lockfile. Vite menyiapkan CSS dan JavaScript untuk halaman Blade. Setelah build selesai, saya jalankan server Laravel dan buka alamat yang muncul di terminal.

**Tunjukkan** hasil build dan alamat server. Biarkan terminal ini berjalan.

## 02:50–03:30 — Login dan periksa dashboard

**Layar** — Buka `/dashboard` pada alamat server di jendela privat. Masukkan `admin@example.com` dengan kata sandi yang salah sekali. Ulangi dengan kata sandi demo dari README.

> Saya coba buka dashboard sebelum masuk. Aplikasi mengarahkan saya ke halaman login. Kalau kata sandinya salah, muncul pesan umum. Sekarang saya masuk dengan akun admin demo. Angka di dashboard sesuai dengan hasil kueri tadi. Jumlah produk menunjukkan banyaknya jenis barang, sedangkan unit stok menjumlahkan seluruh barang yang tersedia.

**Tunjukkan** jumlah produk, kategori, unit stok, dan lima produk terbaru.

## 03:30–04:35 — Tambah kategori dan produk

**Layar** — Buka **Kategori → Tambah kategori**. Simpan kategori **Demo Loom**. Buka **Produk → Tambah produk**, lalu isi formulir.

| Kolom | Nilai |
| --- | --- |
| Kategori | Demo Loom |
| Nama produk | Lampu Meja Demo |
| SKU | `elk-001` untuk percobaan pertama |
| Harga (Rp) | `175000` |
| Stok | `8` |

Klik **Simpan produk**. Setelah muncul pesan SKU sudah digunakan, ganti SKU menjadi `demo-lmp-01`, simpan lagi, lalu muat ulang halaman detail.

> Kategori yang baru saya buat langsung muncul di formulir produk. Saya sengaja memakai SKU Mouse Nirkabel dengan huruf kecil. Aplikasi mengubahnya ke huruf kapital sebelum memeriksa apakah SKU sudah dipakai. Saya cukup memperbaiki SKU, lalu simpan lagi. Di halaman detail, harganya tampil dalam rupiah dan delapan unit masuk status Tersedia.

**Tunjukkan** `DEMO-LMP-01`, **Demo Loom**, **Rp175.000**, dan **Tersedia** setelah halaman dimuat ulang.

## 04:35–05:35 — Pindahkan produk dan cari kembali

**Layar** — Di menu **Kategori**, klik **Hapus** pada **Demo Loom** dan konfirmasi. Setelah muncul penolakan, buka **Produk**, cari `Lampu Meja Demo`, lalu klik **Edit**. Pindahkan ke **Elektronik**, ubah stok menjadi `3`, dan simpan.

> Kategori Demo Loom masih dipakai satu produk, jadi penghapusannya ditolak. Saya pindahkan lampu ini ke Elektronik dan perbarui stoknya menjadi tiga. Sekarang statusnya Menipis. Batasnya satu sampai lima unit. Kalau stoknya nol, statusnya Habis.

Kembali ke daftar produk. Cari `DEMO-LMP-01` dengan filter **Demo Loom**, lalu ganti filter ke **Elektronik** dan klik **Cari** lagi. Klik **Reset**, lalu **Berikutnya**.

**Tunjukkan** pencarian pertama kosong, pencarian kedua menampilkan lampu, dan daftar lengkap bisa dibuka per halaman.

## 05:35–06:10 — Hapus data percobaan

**Layar** — Hapus kategori **Demo Loom** yang kini kosong. Cari kembali `DEMO-LMP-01`. Klik **Hapus**, pilih **Batal**, lalu ulangi dan pilih **Ya, hapus**. Buka dashboard.

> Sekarang kategori lama bisa dihapus. Lampunya masih ada karena sudah pindah ke Elektronik. Saya coba batalkan penghapusan dulu untuk memastikan produknya tetap ada. Setelah saya konfirmasi, produk hilang dari daftar dan angka dashboard kembali seperti sebelum demo.

**Tunjukkan** 50 produk, 5 kategori, dan total stok yang sama dengan hasil kueri awal.

## 06:10–07:10 — Telusuri proses simpan produk

**Layar** — Buka tab editor berikut sesuai urutan. Sorot bagian yang sedang dijelaskan.

| File | Bagian yang disorot |
| --- | --- |
| `routes/web.php` dan `app/Providers/AppServiceProvider.php` | Grup rute produk, `auth`, dan Gate `access-admin` |
| `app/Http/Requests/ProductRequest.php` | Normalisasi SKU dan aturan validasi |
| `app/Http/Controllers/ProductController.php` | Method `store()` dan redirect ke detail |
| `app/Models/Product.php` dan `app/Models/Category.php` | `belongsTo` dan `hasMany` |
| Migrasi `create_products_table` | SKU unik dan `restrictOnDelete()` |
| `resources/views/products/show.blade.php` dan `resources/css/app.css` | Nama kategori, harga, dan tampilan status stok |

> Saya ambil contoh proses saat menyimpan lampu tadi. Permintaan masuk melalui rute produk. Laravel memeriksa sesi dan hak akses admin. Di ProductRequest, SKU dirapikan dan data formulir diperiksa. Itu sebabnya SKU yang sudah dipakai tadi langsung ditolak.
>
> Setelah validasi lolos, controller menyimpan produk lewat Eloquent. Relasi di model memungkinkan halaman detail menampilkan nama kategori dari ID yang tersimpan. Di tingkat database, foreign key juga mencegah kategori terhapus selama masih dirujuk produk. Terakhir, controller mengarahkan pengguna ke halaman detail yang dibuat dengan Blade dan Tailwind CSS.

## 07:10–07:50 — Tunjukkan tes dan logout

**Layar** — Di terminal kedua, buka folder proyek yang sama. Gunakan konfigurasi pengujian yang sudah disiapkan sesuai [panduan pengujian](../README.md#pengujian).

```powershell
php artisan test --compact
```

> Saya menjalankan tes dengan database MySQL terpisah. Beberapa skenarionya sama dengan yang baru kita coba, termasuk penolakan SKU duplikat, perpindahan kategori, dan penghapusan kategori yang masih dipakai. Panduan instalasi dan akun demo tersedia di README.

Tunjukkan hasil tes aktual. Kembali ke aplikasi, klik **Keluar**, lalu buka `/dashboard` lagi.

> Setelah saya keluar, dashboard kembali meminta login. Itu tadi alur Inventory Admin, dari instalasi sampai pengelolaan produk dan stok. Terima kasih.

**Tutup rekaman** saat halaman login terlihat.

---

## Persiapan sebelum merekam

- [ ] Pastikan URL Git bisa diakses reviewer dan alamat clone bebas token.
- [ ] Siapkan folder tujuan baru serta server MySQL dengan database demo kosong. Pertahankan data kerja yang sudah ada.
- [ ] Cek PHP, `pdo_mysql`, Composer, Node.js, npm, dan akses MySQL.
- [ ] Siapkan perintah dan tab editor sesuai urutan demo. Matikan notifikasi dan tutup file berisi kredensial.
- [ ] Saat rekaman dijeda setelah clone, ikuti bagian [Pengujian](../README.md#pengujian) untuk menyiapkan `.env.testing` dan migrasi di `inventory_admin_test`. Pastikan koneksi demo tetap mengarah ke `inventory_admin`.
- [ ] Pastikan kategori **Demo Loom** dan SKU `DEMO-LMP-01` belum dipakai sebelum mencoba fitur.

## Setelah merekam

- [ ] Periksa ulang bagian konfigurasi agar kredensial dan kunci aplikasi tetap privat.
- [ ] Uji tautan Loom di jendela privat, lalu cantumkan tautan yang dapat diakses reviewer di README.
