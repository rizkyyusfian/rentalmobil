# Rentalin

Katalog penyewaan mobil dengan area pengelolaan armada untuk setiap penyedia. Tarif dan kapasitas pada katalog dibaca dari database penyedia yang dipilih melalui subdomain.

![Direktori penyedia rental](docs/desktop.png)

## Instalasi baru

Jalankan `composer install` dan buat .env dari .env.example. Buat tiga skema MySQL lokal kosong bernama `p7_rentalmobil_main`, `p7_rentalmobil_alpha` dan `p7_rentalmobil_beta`. Sesuaikan DB_HOST, DB_PORT, DB_USERNAME dan DB_PASSWORD dengan akun khusus lokal. Jika memakai XAMPP di macOS, gunakan DB_HOST=localhost dan isi DB_SOCKET sesuai lokasi mysql.sock. Atur konfigurasi berikut dan isi DEMO_PASSWORD dengan sandi acak minimal 12 karakter. Jalankan `php artisan key:generate`.

```dotenv
APP_ENV=local
APP_DEBUG=false
APP_URL=http://localhost:8308
DEMO_MODE=true
DB_CONNECTION=mysql
DB_DATABASE=p7_rentalmobil_main
SESSION_DRIVER=file
SESSION_COOKIE=p7_rentalmobil
DEMO_PASSWORD=
```

Jalankan perintah berikut pada skema kosong. Gunakan pengguna MySQL lokal dengan akses ke ketiga skema, lalu masukkan sandi saat diminta. Jalankan seeder ini hanya sekali karena ia membuat tabel rentals dan menambahkan data contoh.

```sh
php artisan migrate --database=landlord --path=database/migrations/landlord
php artisan migrate --database=mysql
mysql -u USER_LOKAL -p p7_rentalmobil_alpha < database/tenant.sql
mysql -u USER_LOKAL -p p7_rentalmobil_beta < database/tenant.sql
php artisan db:seed --class=PortfolioSeeder
```

Seeder membuat enam mobil fiktif dengan ilustrasi SVG, tiga per penyedia. Setelah seeding, gunakan alpha@example.test atau beta@example.test dengan DEMO_PASSWORD tadi. Jangan jalankan seeder pada database aktif.

## Demo lokal

Laravel 13, PHP 8.4, Composer, MySQL atau MariaDB. Perintah ini memakai instalasi lokal dengan dependensi, konfigurasi tenant, skema pusat, dan dua skema armada yang sudah disiapkan. Repositori saja belum menyertakan database siap pakai.

```sh
php artisan serve --host=127.0.0.1 --port=8308 --no-reload
```

1. Buka [Rentalin](http://localhost:8308/) dan pilih **Detail rental**. Lihat mobil penyedia tersebut.
2. Bandingkan tarif [Alpha](http://alpha.localhost:8308/) dan [Beta](http://beta.localhost:8308/).
3. Masuk ke [portal pemilik](http://localhost:8308/login-rental) dengan akun uji dari [PortfolioSeeder](database/seeders/PortfolioSeeder.php). Buka **Data Mobil**. Perubahan tarif harian berlaku untuk armada penyedia yang sedang aktif.

<img src="docs/mobile.png" width="265" alt="Direktori rental di layar ponsel">

## Batas verifikasi

Login, perubahan tarif, tampilan katalog, dan penolakan sesi lintas tenant diuji lokal. Gunakan akun uji hanya di loopback. Demo memblokir unggahan berkas dan pengiriman reservasi yang membutuhkan identitas. Alur pemesanan lengkap, lokasi melalui Google Maps, dan notifikasi belum diverifikasi. Jangan publikasikan konfigurasi lokal atau data pelanggan.

## Penulis dan lisensi

Muhammad Rizky Yusfian Yusuf ([@rizkyyusfian](https://github.com/rizkyyusfian)). Karya asli proyek ini menggunakan [Lisensi MIT](LICENSE). Hak cipta, lisensi dan kredit pustaka, templat, gambar serta kontribusi pihak lain tetap berlaku.

Tata letak awal halaman pelanggan diadaptasi dari [MaleFashion oleh Colorlib](https://colorlib.com/wp/template/malefashion/). Halaman saat ini menggunakan Bootstrap, CSS dan JavaScript khusus Rentalin serta ilustrasi kendaraan sintetis. Kredit Colorlib dipertahankan. Lisensi MIT proyek tidak mencakup templat, font dan pustaka pihak lain.
