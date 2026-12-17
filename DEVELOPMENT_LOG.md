# Catatan pengembangan

## 17 Desember 2026 — Foundation & Access (sedang berjalan)

- Awal FR-AUTH-001, FR-AUTH-003 dan FR-AUTH-004: registrasi pelanggan/merchant, login, logout, dan pembatasan halaman ringkasan per peran. Pendaftaran admin publik ditolak.
- FR-AUTH-003: reset kata sandi melalui token Laravel, dengan verifikasi token tidak valid dan penggunaan ulang; email mengikuti transport yang dikonfigurasi.
- Pengujian menggunakan SQLite dalam memori; database MySQL pengguna tidak dimigrasi atau dihapus oleh pengerjaan ini.
- Belum selesai: profil customer dan merchant, alamat, pendaftaran/verifikasi bisnis, administrasi akun, navigasi portal lengkap, seed admin aman, serta pengujian akses tingkat rekaman. Dashboard saat ini hanya menampilkan identitas akun; bukan dashboard operasional.
- Langkah berikutnya: selesaikan kemampuan Foundation & Access serta pengujiannya sebelum Merchant & Discovery.
