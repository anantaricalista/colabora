# Instalasi awal Co-Labora

## Status fondasi

Repository ini memakai CodeIgniter 3.1.13 dan ditargetkan untuk PHP 8.0.0 sesuai lingkungan pengembangan yang ditentukan. Runtime yang tersedia di workspace implementasi berbeda, sehingga uji runtime PHP 8.0 tetap harus dilakukan di lingkungan target. Satu instalasi dan satu basis data digunakan untuk satu perusahaan; jangan berbagi basis data antarperusahaan.

Fondasi awal menyediakan autentikasi, pengelolaan akun, proyek/tugas, dan peran yang dapat digabung: Administrator Perusahaan, HRD/Payroll, Finance, dan Karyawan. Administrator mengelola akun dan tidak mendapat akses payroll otomatis. Administrator dapat mengganti koordinator proyek dengan karyawan aktif lain. Lihat `docs/business-decisions.md` untuk perilaku yang telah disepakati dan hal yang masih menunggu keputusan.

## Prasyarat

- PHP 8.0 dengan ekstensi `mysqli`, `mbstring`, dan `openssl`.
- MySQL/MariaDB dengan dukungan InnoDB dan `utf8mb4`.
- HTTPS di lingkungan produksi.
- Web server yang mengarahkan permintaan aplikasi ke `index.php`.

URL aplikasi tidak menyertakan `index.php`. Pada Apache, aktifkan
`mod_rewrite` dan izinkan aturan `.htaccess` pada direktori aplikasi
(`AllowOverride All`), lalu restart Apache. Aturan root yang tersedia
mengarahkan URL yang bukan file atau direktori ke `index.php`; file statis
tetap dilayani langsung. Untuk Nginx atau web server lain, konfigurasikan
front controller yang setara dan larang akses langsung ke direktori
`application` dan `system`. Tanpa konfigurasi rewrite tersebut, URL aplikasi
akan menghasilkan 404.

## Konfigurasi

Atur environment variable di konfigurasi PHP-FPM/container atau mekanisme rahasia deployment; jangan simpan nilainya di repository:

| Variable | Kegunaan |
| --- | --- |
| `CI_ENV` | Gunakan `production` untuk deployment; default aplikasi adalah `production`. |
| `COLABORA_BASE_URL` | URL aplikasi, dengan garis miring di akhir. |
| `COLABORA_DB_HOST` | Host MySQL; default `localhost`. |
| `COLABORA_DB_NAME` | Nama basis data khusus instalasi ini. |
| `COLABORA_DB_USER` | Pengguna basis data dengan hak minimum yang diperlukan. |
| `COLABORA_DB_PASSWORD` | Kata sandi basis data. |
| `COLABORA_ENCRYPTION_KEY` | Kunci acak minimal 32 karakter yang hanya tersedia di server; wajib untuk mengenkripsi bukti foto absensi dan rahasia integrasi. Simpan terpisah dari backup database; kehilangan kunci membuat bukti tidak dapat dipulihkan. |

Untuk pengujian lokal, salin `application/config/local_env.example.php` menjadi
`application/config/local_env.php`, lalu isi URL, database, dan kunci enkripsi
sesuai lingkungan Anda. File lokal tersebut diabaikan Git dan dibaca untuk CLI
serta web; environment variable yang sudah ditetapkan server diprioritaskan.
Konfigurasi contoh memakai mode `development` dan hanya untuk lokal. Jangan
gunakan file ini pada server produksi; pastikan direktori `application` tidak
dapat diakses langsung melalui web server. Buat kunci acak dengan
`php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"`, lalu simpan kunci tersebut
secara aman dan jangan membagikannya.

Buat basis data dan akun database dengan charset `utf8mb4`. Pastikan direktori `application/cache` dan `application/logs` hanya dapat ditulis oleh akun aplikasi.

## Pembaruan database manual

Pembaruan database mulai sekarang disediakan sebagai file SQL di
`application/database/sql/`, bukan migrasi PHP. File pertama menambahkan tabel
media terpusat dan profil perusahaan serta referensi foto absensi pada database
Co-Labora yang **sudah memiliki skema dasar**. Skema dasar tidak disertakan dalam
repository; database kosong memerlukan backup skema dasar yang sudah ada sebelum
file pembaruan diterapkan.

Pada XAMPP, buka phpMyAdmin, pilih database Co-Labora, pilih **Import**, lalu
pilih `application/database/sql/20261127130000_company_profiles.sql` dan
jalankan. Backup database dan hentikan akses aplikasi terlebih dahulu. Jalankan
file satu kali dan catat file yang berhasil diterapkan; aplikasi tidak
mencatatnya secara otomatis. Foto absensi lama disalin dalam keadaan terenkripsi
ke tabel media dan kolom lama tetap dipertahankan. Kunci enkripsi harus tetap sama.
Jika terjadi kesalahan, periksa pesan dan tabel yang sudah terbentuk sebelum
mencoba kembali: perintah DDL MySQL dapat tersimpan sebagian. File ini ditujukan
untuk database yang belum menjalankan versi sebelumnya dari file tersebut dan
belum memiliki tabel `media` maupun `company_profiles`. Tabel `migrations` lama
tidak perlu diubah atau dihapus.

Untuk pembaruan berikutnya, terapkan hanya file SQL baru yang belum dijalankan,
sesuai urutan nama file. Pastikan direktori `application` tetap tidak dapat
diakses langsung melalui web server.

## Akun administrator awal

Masukkan data administrator melalui prompt shell, lalu jalankan perintah setup. Dengan cara ini kata sandi tidak menjadi bagian dari argumen perintah atau riwayat shell:

```sh
read -r -p "Nama administrator: " COLABORA_ADMIN_NAME
read -r -p "Email administrator: " COLABORA_ADMIN_EMAIL
read -r -s -p "Kata sandi administrator: " COLABORA_ADMIN_PASSWORD
printf '\n'
export COLABORA_ADMIN_NAME COLABORA_ADMIN_EMAIL COLABORA_ADMIN_PASSWORD
php index.php setup create_admin
unset COLABORA_ADMIN_NAME COLABORA_ADMIN_EMAIL COLABORA_ADMIN_PASSWORD
```

Gunakan kata sandi unik minimal 12 karakter dan hapus variabel dari shell setelah setup. Perintah hanya membuat akun administrator apabila tabel pengguna masih kosong. Administrator kemudian dapat membuat akun dengan satu atau beberapa peran.

Setelah instalasi, pastikan `CI_ENV=production`, `COLABORA_ENCRYPTION_KEY` tersedia, dan HTTPS aktif. Kamera dan geolokasi browser hanya bekerja pada HTTPS atau origin localhost. Jika TLS dihentikan di reverse proxy, konfigurasikan web server agar PHP mengenali koneksi sebagai HTTPS; jangan mempercayai header forwarding yang dapat dikirim langsung oleh klien. Jangan menampilkan error PHP/database kepada pengguna.

## Pengaturan dan absensi

Administrator dapat mengisi profil perusahaan dan mengunggah logo PNG/JPEG maksimal 1 MB; versi sebelumnya tetap disimpan sebagai BLOB di tabel media. Foto absensi juga disimpan pada tabel media dalam keadaan terenkripsi; koordinat terenkripsi tetap berada dalam catatan absensi. Pengaturan zona waktu perusahaan menyediakan WIB (default), WITA, dan WIT. Backup database standar tetap diperlukan; fitur backup database dan optimasinya direncanakan setelah seluruh MVP selesai. Terapkan SQL sebelum menggunakan pengaturan atau absensi.

## Catatan integrasi

Pengaturan dan koneksi Co-Balance belum diimplementasikan. Endpoint yang diketahui hanya uji koneksi `GET /api/koneksi`; API master jasa, penjualan, payroll, dan transaksi belum tersedia. Jangan mengaktifkan sinkronisasi atau menyimpan token sebelum kontrak endpoint dan izin tersedia serta kunci enkripsi server telah disiapkan.
