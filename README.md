# TANGSIT: Tangerang Transit
### WebGIS Integrasi Transportasi Publik dan Analisis Aksesibilitas Spasial Kota Tangerang

![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap_5-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)
![Leaflet](https://img.shields.io/badge/Leaflet-199900?style=for-the-badge&logo=leaflet&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)
![GeoServer](https://img.shields.io/badge/GeoServer-29B6F6?style=for-the-badge&logo=geoserver&logoColor=white)

> **Proyek Akhir (Responsi) Praktikum Pemrograman Geospasial: Web**  
> **Disusun oleh:** Anjeli Rista Devi (25/564877/SV/26879)  
> **Program Studi:** Sarjana Terapan Sistem Informasi Geografis, Departemen Teknologi Kebumian, Sekolah Vokasi, Universitas Gadjah Mada (2026)

---

## Deskripsi Produk

**TANGSIT (Tangerang Transit)** adalah aplikasi WebGIS tematik transportasi publik yang dirancang untuk memetakan sebaran halte, koridor layanan **Trans Tangerang Ayo (BRT Tayo)**, serta menganalisis tingkat aksesibilitas dan kesenjangan layanan (*service gap*) di 13 kecamatan Kota Tangerang.

Platform ini hadir sebagai media informasi geospasial interaktif yang mengintegrasikan data titik halte (aktif dan non-aktif), rute 4 koridor BRT, fasilitas umum (pendidikan, kesehatan, dan pusat perbelanjaan), serta data kependudukan. Melalui analisis *buffer* jangkauan **400 meter** (~5 menit jalan kaki) dan **800 meter** (~10 menit jalan kaki), TANGSIT membantu mengidentifikasi wilayah padat penduduk yang masih minim akses transportasi massal—khususnya Kecamatan Ciledug, Larangan, dan Batuceper.

### Fitur Utama
- **Landing Page & Informasi Layanan:** Pengenalan latar belakang, tarif (Rp2.000), metode pembayaran (QRIS, Tap Kartu, Cash), jam operasional, dan dukungan mode tampilan *Dark/Day Mode*.
- **Peta Interaktif WebGIS:** Pilihan *basemap* (Esri Satellite, OpenStreetMap, dan Tanpa Basemap), *Layer Control*, legenda tematik, *popup* informasi, serta plugin **Leaflet Fullscreen**.
- **Integrasi GeoServer (WMS):** Layer poligon batas kecamatan terklasifikasi berdasarkan rasio halte per 10.000 jiwa (`tangsit:kec_tgr`) menggunakan simbologi SLD.
- **Filter, Pencarian & Tabel Dinamis:** Filter interaktif berdasarkan koridor dan status halte, fitur pencarian cepat, grafik analitik (Chart.js), serta tabel data kecamatan dan halte yang terhubung langsung ke basis data **MySQL**.

---

## Teknologi Pembangun

Produk akhir WebGIS TANGSIT dibangun menggunakan kombinasi teknologi *frontend*, *backend*, basis data, dan server geospasial berikut:

| Komponen | Teknologi | Fungsi dalam Sistem |
| :--- | :--- | :--- |
| **Struktur & Gaya** | HTML5 & CSS3 | Membangun kerangka halaman, tata letak responsif, dan desain *glassmorphism* (*Dark/Day Mode*). |
| **Framework UI** | Bootstrap 5.3 | Mengatur sistem grid responsif, tabel data, formulir filter, dan komponen antarmuka. |
| **Pustaka Peta** | Leaflet JS 1.9.4 | Menampilkan peta interaktif, *layer* GeoJSON, *circle buffer*, *marker*, *tooltip*, dan *popup*. |
| **Plugin Peta** | Leaflet Fullscreen | Menyediakan kontrol layar penuh (*fullscreen*) pada antarmuka peta WebGIS. |
| **Visualisasi Data** | Chart.js | Menyajikan grafik status halte, distribusi per koridor, dan rasio halte per kecamatan. |
| **Basis Data** | MySQL & PHP | Menyimpan dan menyajikan data tabular kecamatan serta titik halte ke tabel dan peta melalui *endpoint* API (`get_kecamatan.php` & `get_halte.php`). |
| **Server Spasial** | GeoServer (WMS) | Mempublikasikan layanan peta web (WMS) batas kecamatan Kota Tangerang (`tangsit:kec_tgr`) dengan *styling* XML SLD. |

---

## Sumber Data

Seluruh data spasial dan non-spasial yang digunakan dalam pengembangan TANGSIT bersumber dari:
1. **Dinas Perhubungan Kota Tangerang:** Data titik halte (aktif & non-aktif) dan jalur rute 4 koridor Trans Tangerang Ayo (BRT Tayo).
2. **Badan Pusat Statistik (BPS) Kota Tangerang:** Data batas administrasi, luas wilayah, jumlah penduduk, dan kepadatan penduduk per kecamatan (2023).
3. **OpenStreetMap (OSM):** Data sebaran fasilitas umum di Kota Tangerang (sekolah/kampus, rumah sakit/puskesmas, dan pusat perbelanjaan/mall).

---

## Tangkapan Layar Komponen Penting

Berikut adalah dokumentasi visual dari komponen utama WebGIS TANGSIT:

### 1. Landing Page
![Landing Page TANGSIT](screenshoot/landing_page.png)

### 2. Peta Interaktif WebGIS (Leaflet JS & GeoServer WMS)
![Peta Interaktif WebGIS](screenshoot/peta_webgis.png)

### 3. Dashboard Statistik & Filter Layanan
![Statistik dan Informasi Layanan TANGSIT](screenshoot/statistik_webgis.png)

### 4. Tabel Data Kecamatan (MySQL Database)
![Tabel Data Kecamatan MySQL](screenshoot/tabel_database.png)

---

## Cara Menjalankan di Lokal (Localhost)

1. Pastikan **XAMPP** (Apache & MySQL) serta **GeoServer** (`localhost:8080`) sudah aktif.
2. Letakkan seluruh folder project di dalam `C:/xampp/htdocs/tangsit/`.
3. Impor file database `.sql` ke **phpMyAdmin** melalui MySQL.
4. Pastikan *workspace* `tangsit` dan layer `kec_tgr` aktif di GeoServer dengan *style* SLD terpasang.
5. Akses melalui browser di alamat: `http://localhost/tangsit/`.