# Penitipan anak • Antrean dan pengasuh

Dasbor admin menampilkan jumlah anak yang menunggu, transaksi dan pegawai. Buka antrean untuk melihat kebutuhan pengasuh. Gunakan sesi terpisah untuk mencoba peran orang tua dan pegawai.

![Penitipan anak • Antrean dan pengasuh pada desktop](docs/desktop.png)

[Lihat tampilan ponsel](docs/mobile.png)

Enam peserta fiktif tampil dalam antrean dan transaksi. Akun demo admin, wali dan pengasuh memakai data sintetis.

## Demo lokal

Diuji dengan Laravel 13, PHP 8.4, Composer dan SQLite. Jika konfigurasi dan database demo sudah tersedia, langsung jalankan server dari direktori proyek.

```sh
php artisan serve --host=127.0.0.1 --port=8513
```

[Buka demo](http://127.0.0.1:8513/login). Masuk dengan `admin@example.test` dan nilai `P5_DEMO_PASSWORD` dari .env lokal. Akun orang tua `demo2@example.test` dan pegawai `demo3@example.test` menggunakan sandi demo proyek yang sama.

## Persiapan salinan baru

Untuk salinan baru tanpa .env dan tanpa database, aktifkan ekstensi PHP pdo_sqlite. Buat .env khusus lokal dengan pengaturan berikut. Ganti lokasi SQLite dengan jalur absolut ke berkas di folder database proyek dan gunakan sandi acak yang berbeda di setiap proyek. Jangan bagikan .env atau database lokal.

```dotenv
APP_ENV=local
APP_DEBUG=false
APP_URL=http://127.0.0.1:8513
APP_KEY=
DB_CONNECTION=sqlite
DB_DATABASE=/jalur/absolut/childcare/database/p5_demo.sqlite
DB_FOREIGN_KEYS=true
SESSION_DRIVER=file
SESSION_COOKIE=childcare_demo
CACHE_DRIVER=file
CACHE_STORE=file
MAIL_MAILER=log
QUEUE_CONNECTION=sync
P5_DEMO_PASSWORD=
```

Sesudah mengisi .env, jalankan perintah berikut di macOS atau Linux. Seeder hanya untuk database demo baru dan dapat memperbarui baris contoh yang sudah ada.

```sh
composer install
php artisan key:generate
touch database/p5_demo.sqlite
php artisan migrate
php artisan db:seed --class='App\Seeders\PortfolioDemoSeeder'
```

## Verifikasi dan batasan

Jalankan `vendor/bin/phpunit --do-not-cache-result`. Sebanyak 5 tes lulus. Halaman utama diperiksa pada lebar 320, 390 dan 1360 piksel di Chrome lokal. Status pembayaran disimulasikan. Kamera dan unggahan bukti transfer belum diuji. Hindari data anak atau dokumen asli.

## Penulis dan lisensi

Muhammad Rizky Yusfian Yusuf ([@rizkyyusfian](https://github.com/rizkyyusfian)). Karya asli proyek ini menggunakan [Lisensi MIT](LICENSE). Hak cipta, lisensi dan kredit pustaka, templat, gambar serta kontribusi pihak lain tetap berlaku.
