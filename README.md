# Aplikasi Seleksi Mahasiswa Menggunakan Metode AHP dan SAW

## 📌 Deskripsi Aplikasi
Aplikasi ini merupakan **Sistem Pendukung Keputusan (SPK)** yang digunakan untuk membantu proses **seleksi mahasiswa** berdasarkan beberapa kriteria penilaian.  
Metode yang digunakan dalam aplikasi ini adalah:

- **AHP (Analytical Hierarchy Process)** → untuk menentukan bobot setiap kriteria
- **SAW (Simple Additive Weighting)** → untuk melakukan perangkingan mahasiswa

Aplikasi ini berbasis **Web (PHP & MySQL)** dan dirancang untuk mempermudah admin dalam:
- Mengelola data mahasiswa
- Mengelola kriteria dan sub kriteria
- Menghitung bobot kriteria menggunakan AHP
- Menentukan peringkat mahasiswa menggunakan SAW
- Mencetak hasil seleksi

---

## 🎯 Tujuan Aplikasi
- Membantu pengambilan keputusan secara objektif
- Mengurangi subjektivitas dalam seleksi mahasiswa
- Menghasilkan peringkat mahasiswa berdasarkan nilai dan bobot kriteria
- Menyediakan hasil seleksi yang transparan dan terstruktur

---

## 🧠 Metode yang Digunakan

### 1. Analytical Hierarchy Process (AHP)
AHP digunakan untuk **menghitung bobot kepentingan setiap kriteria** melalui:
- Perbandingan berpasangan antar kriteria
- Normalisasi matriks
- Perhitungan eigen vector (bobot kriteria)
- Pengujian konsistensi (Consistency Ratio)

Implementasi AHP terdapat pada file:
- `bobot_ahp.php`

---

### 2. Simple Additive Weighting (SAW)
SAW digunakan untuk **menghitung nilai preferensi dan peringkat mahasiswa**, dengan langkah:
1. Menentukan nilai alternatif (mahasiswa)
2. Normalisasi nilai berdasarkan tipe kriteria (benefit/cost)
3. Mengalikan nilai normalisasi dengan bobot AHP
4. Menjumlahkan seluruh nilai untuk mendapatkan skor akhir
5. Mengurutkan skor untuk menentukan peringkat

Implementasi SAW terdapat pada file:
- `seleksi.php`
- `hasil.php`
- `cetak_hasil.php`

---

## 🗂️ Struktur Folder dan Penjelasan File

### 📁 assets/
Berisi file pendukung tampilan aplikasi.
- `css/style.css` → Mengatur tampilan (layout, warna, font)

---

### 📁 components/
Berisi komponen tampilan yang digunakan berulang:
- `head.php` → Header HTML dan pemanggilan CSS
- `navbar.php` → Navigasi atas
- `sidebar.php` → Menu samping
- `footer.php` → Footer halaman

---

### 📁 config/
- `database.php` → Konfigurasi koneksi database MySQL

---

### 📁 database/
Berisi file database (SQL) untuk pembuatan tabel.

---

### 📄 File Utama Aplikasi

| File | Fungsi |
|----|----|
| `login.php` | Halaman login user |
| `register.php` | Halaman registrasi user |
| `check_login.php` | Proses validasi login |
| `logout.php` | Proses logout |
| `dashboard.php` | Halaman utama setelah login |
| `profile.php` | Halaman profil user |

---

### 📄 Manajemen Mahasiswa
| File | Fungsi |
|----|----|
| `mahasiswa.php` | Menampilkan data mahasiswa |
| `tambah_mahasiswa.php` | Menambah data mahasiswa |
| `hapus_mahasiswa.php` | Menghapus data mahasiswa |

---

### 📄 Manajemen Kriteria
| File | Fungsi |
|----|----|
| `kriteria.php` | Menampilkan data kriteria |
| `tambah_kriteria.php` | Menambah kriteria |
| `sub_kriteria.php` | Menampilkan sub kriteria |
| `tambah_sub_kriteria.php` | Menambah sub kriteria |

---

### 📄 Penilaian & Perhitungan
| File | Fungsi |
|----|----|
| `penilaian.php` | Input nilai mahasiswa |
| `input_nilai.php` | Proses penyimpanan nilai |
| `bobot_ahp.php` | Perhitungan bobot AHP |
| `seleksi.php` | Proses seleksi menggunakan SAW |
| `hasil.php` | Menampilkan hasil perangkingan |
| `cetak_hasil.php` | Cetak hasil seleksi |

---

## 🔄 Alur Kerja Sistem
1. Admin login ke sistem
2. Admin menginput data mahasiswa
3. Admin menginput kriteria dan sub kriteria
4. Admin melakukan perbandingan kriteria (AHP)
5. Sistem menghitung bobot kriteria
6. Admin menginput nilai mahasiswa
7. Sistem melakukan perhitungan SAW
8. Sistem menampilkan dan mencetak hasil seleksi

---

## 🛠️ Cara Menggunakan Aplikasi

### 1️⃣ Persiapan
- Install **XAMPP / Laragon**
- Aktifkan **Apache** dan **MySQL**

---

### 2️⃣ Import Database
1. Buka `phpMyAdmin`
2. Buat database (`spk_ahp_saw`)
3. Import file SQL yang ada di folder `database/`

---

### 3️⃣ Konfigurasi Database
Edit file: config/database.php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "spk_ahp_saw";
