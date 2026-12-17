# Catatan pengembangan

## Katalog global — kategori

- FR-CAT-006 sebagian: admin dapat membuat, mengubah, dan menonaktifkan kategori global; merchant tidak dapat membuat kategori.
- Kode URL kategori unik dan divalidasi di server. Perubahan kategori dan audit disimpan dalam satu transaksi.
- Pengaitan kategori ke kombinasi menu belum tersedia. Penonaktifan tidak menghapus rekaman kategori.

## Katalog merchant — paket

- FR-CAT-001 sebagian: merchant dapat membuat, mengubah, menonaktifkan, dan mengarsipkan paket sendiri dengan harga integer IDR positif.
- FR-CAT-004 sebagian: perubahan paket dicatat atomik di activity_logs; paket diarsipkan tetap tersimpan dan tidak dapat diubah.
- Paket belum mempunyai kombinasi menu/foto/kategori. Penolakan penawaran arsip dalam transaksi dan snapshot historis belum dapat diuji sampai modul transaksi tersedia.

## 17 Desember 2026 — Foundation & Access (sedang berjalan)

- Awal FR-AUTH-001, FR-AUTH-003 dan FR-AUTH-004: registrasi pelanggan/merchant, login, logout, dan pembatasan halaman ringkasan per peran. Pendaftaran admin publik ditolak.
- FR-AUTH-003: reset kata sandi melalui token Laravel, dengan verifikasi token tidak valid dan penggunaan ulang; email mengikuti transport yang dikonfigurasi.
- FR-AUTH-005 dan FR-CUS-001 sebagian: profil individu dibuat saat registrasi; pelanggan dapat mengubah nama, email, telepon, dan kata sandi sendiri.
- FR-CUS-001 sebagian: pelanggan individu dapat menambah dan mengubah satu alamat pengiriman, termasuk koordinat opsional; kepemilikan diperiksa melalui policy.
- FR-CUS-002/003 sebagian: pengajuan bisnis disimpan sebagai snapshot; admin dapat menyetujui atau menolak dengan alasan. Dokumen pendukung opsional disimpan privat dan dapat diakses pemohon/admin; format dan ukuran dikonfigurasi di `config/kami.php`. Persetujuan mengaktifkan tipe bisnis dan beberapa alamat. Seeder admin memerlukan kredensial eksplisit, tanpa mengubah akun yang sudah ada.
- FR-CUS-004 sebagian: akun bisnis terverifikasi dapat mengubah profil organisasi dan memilih alamat utama. Perubahan profil tidak mengubah snapshot pengajuan.
- FR-AUTH-002/FR-MER-002 sebagian: registrasi membuat profil onboarding merchant; merchant dapat menyimpan informasi lokasi dan minimum porsi. Persetujuan operasional dan pemeriksaan katalog belum tersedia.
- Foundation UI: navigasi portal berdasarkan peran untuk fitur yang tersedia, termasuk menu seluler native; pemeriksaan visual pada lebar 360/768/1440 masih perlu dilakukan.
- FR-AUTH-005 sebagian: merchant dapat mengganti kata sandi setelah memverifikasi kata sandi saat ini.
- Pengujian menggunakan SQLite dalam memori; database MySQL pengguna tidak dimigrasi atau dihapus oleh pengerjaan ini.
- Belum selesai: persetujuan merchant, administrasi akun lainnya, navigasi portal untuk modul yang belum tersedia, serta pengujian akses tingkat rekaman lainnya. Dashboard saat ini hanya menampilkan identitas akun; bukan dashboard operasional.
- Langkah berikutnya: selesaikan kemampuan Foundation & Access serta pengujiannya sebelum Merchant & Discovery.
