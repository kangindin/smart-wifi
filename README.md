# Kang Idin Smart WiFi

Portal WiFi pengunjung Kang Idin berbasis Laravel 12. Tahap saat ini menyediakan
halaman preview portal, login/dashboard admin, dan master cabang, site UniFi,
kelompok usia, serta video promosi. Otorisasi pengunjung melalui UniFi belum aktif.

## Persyaratan

- PHP 8.3
- Composer
- MariaDB (XAMPP untuk pengembangan lokal)
- Ekstensi PHP: `curl`, `fileinfo`, `mbstring`, `mysqli`, `openssl`, `pdo_mysql`, dan `zip`
- Batas upload PHP: `upload_max_filesize=100M` dan `post_max_size=110M`

## Menjalankan secara lokal (PowerShell)

1. Jalankan MySQL dari XAMPP.
2. Buat database yang namanya sesuai dengan `DB_DATABASE` pada `.env`, misalnya
   `laravel`, bila belum ada.
3. Pastikan pengaturan koneksi pada `.env` sesuai dengan MariaDB lokal. Template
   menggunakan `root` tanpa password hanya untuk XAMPP lokal; gunakan akun database
   khusus dan kredensial yang aman pada server.
4. Jalankan:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate
php artisan wifi:admin:create
& 'C:\tools\php83\php.exe' artisan serve --port=8137
```

Jika `.env` sudah tersedia, lewati `Copy-Item`. Buka `/admin/login` untuk masuk
setelah membuat akun admin melalui command di atas.

Server harus dijalankan dengan PHP 8.3 yang memiliki `post_max_size=110M` dan
`upload_max_filesize=100M`. Jika upload mengembalikan HTTP 413, hentikan server
yang sedang berjalan lalu jalankan ulang dengan perintah di atas. Untuk memeriksa
konfigurasi PHP yang dipakai:

```powershell
& 'C:\tools\php83\php.exe' -r "echo php_ini_loaded_file(), PHP_EOL, 'post_max_size=', ini_get('post_max_size'), PHP_EOL, 'upload_max_filesize=', ini_get('upload_max_filesize'), PHP_EOL;"
```

## Pemeriksaan

```powershell
php artisan test
composer audit
vendor\bin\pint.bat --test
```

## Kebutuhan integrasi captive portal UniFi

Alur yang dituju: pengunjung terhubung ke SSID guest, diarahkan UniFi ke portal
HTTPS, memilih rentang usia tanpa mengisi tanggal lahir, lalu melihat video yang
sesuai. Setelah video diputar minimal 20 detik, backend mengotorisasi sesi guest
melalui controller UniFi; barulah akses internet diberikan.

Sebelum integrasi, kumpulkan dan verifikasi:

- **Controller dan kompatibilitas:** model Cloud Key/gateway/controller, versi UniFi
  OS dan UniFi Network Application, site pilot, serta dokumentasi API resmi yang
  cocok dengan versi tersebut. Model AP U6 dan U7-LR sudah dilaporkan, tetapi itu
  belum cukup untuk memastikan dukungan captive portal/API.
- **Jaringan guest:** SSID, VLAN/subnet, DHCP/DNS, isolasi client, firewall, batas
  sesi/kecepatan/kuota, dan aturan *walled garden*. Client guest harus dapat
  mencapai portal serta sumber video melalui HTTPS.
- **Konektivitas backend:** domain portal dan sertifikat HTTPS yang valid; jalur
  privat/VPN dari aplikasi ke controller; aturan firewall yang membatasi koneksi
  API. Jangan membuka API controller ke internet publik.
- **Kontrak redirect dan otorisasi:** parameter sesi yang dikirim UniFi (misalnya
  site dan identitas client), cara memvalidasi konteks tersebut, endpoint otorisasi,
  lama sesi, serta perilaku saat controller tidak tersedia. Detail ini bergantung
  versi controller dan harus dicocokkan dengan dokumentasi resminya.
- **Keamanan dan privasi:** kredensial API hanya disimpan di server/secret manager,
  tidak di browser, URL, log, atau repository. Tetapkan pemberitahuan privasi,
  retensi data, dan pengujian pilot pada perangkat Android, iOS, serta laptop.

**Status saat ini:** halaman pemilihan rentang usia dan video 20 detik adalah
preview. Penghitung berjalan di browser dan dapat dilewati; tombol **Sambungkan
WiFi** hanya menampilkan bahwa otorisasi UniFi belum aktif. Sebelum produksi,
validasi durasi tonton dan konteks sesi di backend lalu uji otorisasi pada satu site
pilot. Jangan menganggap tombol atau penghitung saat ini sudah memberi perlindungan
jaringan.

Checklist pemeriksaan controller, segmentasi, privasi, dan kriteria PoC lebih
lengkap ada di [docs/assessment-unifi-jaringan.md](docs/assessment-unifi-jaringan.md).

## Status portal

Halaman `/` adalah preview yang menyatakan akses WiFi belum aktif. Dashboard admin
hanya dapat dibuka oleh akun yang dibuat dengan command `wifi:admin:create`;
pendaftaran publik tidak tersedia. Upload promosi hanya menerima MP4 hingga 100 MB.
Pengunjung harus memilih kelompok usia; video aktif yang sesuai baru ditampilkan.
Tombol sambung terbuka setelah video diputar selama 20 detik, tetapi akses internet
belum aktif hingga integrasi UniFi selesai. Jangan gunakan portal sebagai
produksi sebelum alur captive portal, persetujuan privasi, kelompok usia, dan
integrasi UniFi diverifikasi di cabang pilot.
