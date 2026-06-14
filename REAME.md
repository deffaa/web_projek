# 👥 Sistem Manajemen Data Warga Setempat

Aplikasi web sederhana untuk melakukan manajemen data kependudukan warga (CRUD), dilengkapi dengan fitur unggah lampiran berkas (*multiple files upload*), tanda tangan digital (*digital signature canvas*), pencarian langsung (*live search*), serta ekspor data laporan ke format Excel dan PDF.

---

## 🚀 Fitur Utama
* **Sistem Autentikasi Secure Session:** Proteksi halaman dashboard menggunakan login admin berbasis data terenkripsi di database MySQL.
* **Manajemen Data Warga (CRUD):** Tambah, lihat, ubah, dan hapus data NIK serta Nama Warga secara permanen dari database.
* **Multiple Files Upload:** Mengunggah dan menautkan banyak berkas lampiran sekaligus untuk setiap warga.
* **Canvas Tanda Tangan Digital:** Fitur coretan tanda tangan langsung di layar menggunakan Canvas API JavaScript yang disimpan dalam format Base64 Data URL ke database.
* **Live Search Table:** Memfilter data tabel warga secara instan berdasarkan kecocokan NIK atau Nama tanpa perlu me-refresh halaman.
* **Ekspor Laporan:** Mengunduh ringkasan tabel data warga langsung ke file Microsoft Excel (`.xls`), format PDF, atau cetak ke printer fisik.

---

## 📂 Struktur Folder Proyek
```text
WEB_PROJEK/
├── uploads/             # Folder penyimpanan berkas warga yang diunggah
├── data_warga.sql      # File backup / struktur database mentah MySQL
├── index.php           # Halaman utama (Form Login & Dashboard Utama)
├── koneksi.php         # Konfigurasi koneksi ke server MySQL Database
├── login.php           # Pemroses autentikasi login (Session controller)
├── logout.php          # Penghancur session untuk keluar sistem secara aman
├── proses.php          # Pemroses logika CRUD (Insert, Update, Delete) ke MySQL
├── script.js           # Logika client-side (Modal, Canvas TTD, Search, & Export)
└── style.css           # Desain tampilan UI antarmuka (Responsive Modern CSS)