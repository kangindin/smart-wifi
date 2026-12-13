# Assessment UniFi dan Jaringan

Dokumen kerja untuk mengumpulkan fakta dan memutuskan kelayakan proof of concept (PoC)
Kang Idin Smart WiFi. Isi berdasarkan konfigurasi aktual; jangan mencantumkan kata sandi,
API key, token, atau data pasien.

## Status assessment

- Tanggal:
- PIC IT:
- Cabang kandidat pilot:
- PIC cabang:
- Status: Belum dimulai / Berjalan / Selesai

## 1. Controller dan kompatibilitas UniFi

| Pemeriksaan | Hasil / bukti | Status |
|---|---|---|
| Model controller (Cloud Key Gen2 / Gen2 Plus / lainnya) | | Belum diperiksa |
| Versi UniFi OS | | Belum diperiksa |
| Versi UniFi Network Application | | Belum diperiksa |
| Site yang dikelola dan pemetaan ke cabang | | Belum diperiksa |
| Jumlah AP, switch, dan gateway per site | Model AP yang dilaporkan: UniFi U6 dan Ubiquiti U7-LR BE5000 (WiFi 7, uplink 2.5GbE); jumlah per model/site serta jumlah switch dan gateway belum diketahui | Sebagian |
| Model AP dan versi firmware per site | UniFi U6 (submodel belum diketahui) dan Ubiquiti U7-LR BE5000 (WiFi 7, uplink 2.5GbE) dilaporkan. Informasi versi Official terbaru U7-LR yang diberikan: 8.0.78 atau 0.0.64; versi yang terpasang di perangkat belum diverifikasi | Sebagian |
| Model dan firmware gateway di cabang pilot | | Belum diperiksa |
| Dukungan external captive portal dan guest authorization pada versi terpasang | | Belum diverifikasi |
| Dokumentasi/API resmi yang sesuai versi controller | | Belum diverifikasi |
| Kapasitas controller terhadap jumlah site dan perangkat | | Belum diverifikasi |

Lampirkan screenshot halaman About/version dan inventaris perangkat yang sudah
disamarkan dari informasi sensitif.

## 2. Topologi dan segmentasi jaringan

| Pemeriksaan | Hasil / bukti | Status |
|---|---|---|
| Diagram koneksi internet, firewall, gateway, switch, AP, dan controller | | Belum tersedia |
| VLAN/subnet Guest WiFi dan rentang DHCP | | Belum diperiksa |
| VLAN/subnet Office, Server, dan Operational Device | | Belum diperiksa |
| SSID guest dan pemetaan SSID ke VLAN | | Belum diperiksa |
| Isolasi klien guest dan aturan antar-VLAN | | Belum diuji |
| Kebijakan DNS, DHCP, firewall, dan akses internet guest | | Belum diperiksa |
| Durasi sesi, batas kecepatan, dan kuota yang diinginkan | | Belum diputuskan |
| Akses guest ke LIS, HIS, database, CCTV, serta jaringan internal diblokir | | Belum diuji |

Target desain: jaringan guest hanya dapat mengakses internet dan tujuan portal/media
yang memang diperlukan. Validasi aturan firewall dengan PIC jaringan sebelum pilot.

## 3. Koneksi aplikasi ke controller

| Pemeriksaan | Hasil / bukti | Status |
|---|---|---|
| Lokasi hosting aplikasi dan controller | | Belum diputuskan |
| Jalur VPN/jaringan privat dari VPS ke controller | | Belum diperiksa |
| Alamat dan port controller yang dapat dicapai melalui jalur privat | | Belum diuji |
| Kebijakan firewall dan pembatasan sumber koneksi | | Belum diperiksa |
| Metode autentikasi API resmi yang didukung versi terpasang | | Belum diverifikasi |
| Penyimpanan secret di environment/secret manager | | Belum dirancang |
| Prosedur rotasi/revokasi secret dan audit akses | | Belum dirancang |
| Perilaku sistem ketika controller/API tidak tersedia | | Belum diputuskan |

Jangan membuka API administrasi controller ke internet publik. Jangan menyimpan
credential atau token di dokumen assessment, issue publik, maupun repository.

## 4. Captive portal dan alur pengunjung

- [ ] Tentukan portal eksternal dan URL HTTPS yang akan digunakan.
- [ ] Verifikasi redirect UniFi menuju portal pada versi aktual.
- [ ] Tentukan parameter/context yang diteruskan UniFi untuk identifikasi sesi dan site.
- [ ] Verifikasi alur otorisasi guest melalui API resmi pada satu perangkat uji.
- [ ] Tentukan walled garden minimum untuk domain portal dan sumber video.
- [ ] Pastikan akses baru gagal secara jelas (tidak dianggap berhasil) saat portal/API gagal.
- [ ] Uji tombol Play dan fallback tanpa autoplay.
- [ ] Uji Android, iOS, dan laptop termasuk captive network assistant.
- [ ] Uji private/randomized MAC dan perilaku reconnect/timeout.

Catat versi OS/browser, model perangkat, langkah reproduksi, hasil, dan waktu pengujian;
jangan mencatat identitas pribadi pengunjung.

## 5. Privasi, logging, dan operasional

- [ ] Persetujuan kategori usia sukarela (tanpa tanggal lahir lengkap).
- [ ] Teks pemberitahuan privasi dan persetujuan materi promosi disetujui pihak terkait.
- [ ] Tidak mengumpulkan nama/nomor telepon dan tidak menghubungkan sesi WiFi ke rekam medis.
- [ ] MAC yang dibutuhkan sementara untuk otorisasi dilindungi; analitik menggunakan pseudonim/hash.
- [ ] Masa retensi sesi dan statistik ditetapkan.
- [ ] Hak akses admin dibatasi sesuai peran dan aktivitas penting diaudit.
- [ ] Backup, pemulihan, monitoring, dan PIC insiden ditetapkan.
- [ ] Prosedur gangguan koneksi internet, VPS, VPN, dan controller disepakati.

## 6. Keputusan sebelum PoC

| Keputusan | Penanggung jawab | Hasil / tanggal |
|---|---|---|
| Cabang pilot dan PIC operasional | | |
| Kelayakan controller, versi, site, dan kapasitas | | |
| Jalur privat VPS ke controller | | |
| SSID/VLAN guest serta batas sesi/kecepatan/kuota | | |
| Domain portal dan sumber video untuk walled garden | | |
| API guest authorization yang akan diuji | | |
| Perangkat uji Android, iOS, dan laptop | | |
| Persetujuan privasi dan konten promosi | | |

### Kriteria lanjut ke PoC

PoC dapat dimulai setelah versi dan kapasitas UniFi diketahui, jalur aman dari aplikasi
ke controller disetujui, segmentasi guest tervalidasi, cabang pilot ditentukan, dan
pengujian otorisasi API dapat dilakukan tanpa mengekspos API administrasi ke internet.
