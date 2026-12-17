# Kami Catering

Kami Catering adalah aplikasi marketplace katering berbasis Laravel yang sedang dikembangkan untuk mempertemukan pelanggan dan merchant. Ruang lingkupnya mencakup pemesanan satu kali dan kontrak katering berlangganan; pembayaran dan pengiriman pihak ketiga direncanakan sebagai simulasi untuk demonstrasi.

## Status pengembangan

Pengelolaan paket merchant sudah tersedia di `/merchant/packages`: buat, ubah, aktif/nonaktif, serta arsip. Admin dapat mengelola kategori makanan global di `/admin/categories`. Riwayat perubahan paket dan kategori disimpan. Kombinasi menu, foto, pengaitan kategori dengan menu, dan marketplace belum tersedia; paket belum dapat dipesan.

Aplikasi **belum siap digunakan sebagai marketplace**. Tahap Foundation & Access sedang berjalan. Saat ini tersedia registrasi pelanggan dan merchant, login, logout, reset kata sandi, navigasi dan pembatasan halaman berdasarkan peran, profil dasar pelanggan dan merchant, alamat pelanggan, serta pengajuan dan keputusan verifikasi bisnis. Dashboard masih sederhana dan belum menampilkan data operasional.

Persetujuan operasional merchant, katalog dan pencarian, pesanan, langganan, invoice, pembayaran, pengiriman, komplain, serta fungsi administrasi lainnya belum selesai. Lihat [DEVELOPMENT_LOG.md](DEVELOPMENT_LOG.md) dan [CHANGELOG.md](CHANGELOG.md) untuk rincian kemajuan.

## Teknologi dan prasyarat

- PHP 8.3 atau lebih baru yang kompatibel dengan dependensi di `composer.lock`, dengan ekstensi PDO MySQL dan SQLite.
- Composer 2, MySQL lokal (misalnya melalui Laragon), serta Node.js dan npm untuk aset Vite.
- Laravel 13, Blade, Eloquent dan PHPUnit sesuai versi yang terkunci dalam proyek.

## Menjalankan secara lokal

1. Instal dependensi: `composer install` dan `npm install`.
2. Jika belum ada, salin `.env.example` menjadi `.env`, lalu jalankan `php artisan key:generate`. Jangan mengganti `APP_KEY` pada instalasi yang sudah memiliki data terenkripsi.
3. Buat database MySQL kosong secara terpisah, lalu isi `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env` sesuai lingkungan lokal. Jangan membagikan `.env`.
4. Pastikan nama database tujuan benar, lalu jalankan `php artisan migrate`. Perintah `migrate:fresh` menghapus tabel dan tidak boleh digunakan pada database berisi data yang ingin dipertahankan.
5. Jalankan `npm run build` dan `php artisan serve`, lalu buka alamat yang ditampilkan Artisan. Untuk pengembangan aset, `npm run dev` dapat digunakan pada terminal terpisah.

Email bawaan menggunakan `MAIL_MAILER=log`: tautan reset dicatat di `storage/logs/laravel.log`, bukan dikirim. Log dapat berisi tautan sensitif; jangan bagikan atau commit log tersebut. Transport email dapat diganti untuk lingkungan pengembangan yang sesuai.

Untuk membuat admin demo, isi `DEMO_ADMIN_NAME`, `DEMO_ADMIN_EMAIL`, dan `DEMO_ADMIN_PASSWORD` di `.env`, lalu jalankan `php artisan db:seed`. Kata sandi harus minimal 12 karakter. Seeder tidak mengubah akun yang sudah ada dan tidak membuat admin kedua; kosongkan kembali variabel kata sandi setelah akun dibuat. Jangan menaruh nilai kredensial dalam `.env.example` atau repository.

Dokumen pendukung pengajuan bisnis bersifat opsional dan disimpan di `storage/app/private/business-verification`, bukan di direktori publik. Hanya pemohon dan admin yang dapat mengunduhnya setelah masuk. Format dan batas ukuran dapat diatur di `config/kami.php`; lindungi direktori tersebut dalam proses backup dan jangan commit isinya.

## Pengujian

Jalankan `php artisan test` untuk seluruh tes dan `vendor/bin/pint --test` untuk pemeriksaan format PHP. Konfigurasi PHPUnit memakai SQLite dalam memori, sehingga tes tidak menggunakan database MySQL pada `.env`. Pengujian integrasi terhadap MySQL, pemeriksaan responsif, dan penerimaan seluruh alur bisnis masih diperlukan.

## Keamanan dan batasan

Jangan menyimpan kredensial, data pribadi, file bukti privat, atau database produksi di repository. `APP_DEBUG=true` hanya untuk pengembangan lokal. Belum ada integrasi pembayaran atau kurir aktif, dan belum ada ekspor SQL demo atau data demo siap pakai. Jadwal worker, backup, HTTPS, hak akses, dan konfigurasi produksi harus disiapkan serta diverifikasi sebelum deployment.

Kebutuhan bisnis dan desain tersedia dalam `PRD.md` dan `designme.md` pada lingkungan pengembangan; kedua dokumen saat ini dikecualikan oleh `.gitignore`. Publikasi repository atau deployment dilakukan terpisah setelah aplikasi siap dan diminta oleh pemilik proyek.
