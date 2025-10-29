# ✈️ Aplikasi Pemesanan Tiket Pesawat

Aplikasi web berbasis **PHP dan MySQL** untuk mengelola pemesanan tiket pesawat secara sederhana.  
Dilengkapi dengan fitur CRUD (Create, Read, Update, Delete), pencarian data, pagination, serta validasi input untuk mencegah kesalahan pengguna.

---

## 🚀 Fitur Utama

| Fitur | Deskripsi |
|-------|------------|
| 🟢 **Create** | Tambah data pemesanan dengan validasi sisi server dan pesan sukses/gagal. |
| 🔵 **Read** | Tampilkan daftar semua pemesanan dengan urutan berdasarkan `created_at DESC`. |
| 🟡 **Read Detail** | Lihat detail tiap pemesanan (nama, maskapai, tujuan, tanggal, harga). |
| 🟣 **Update** | Edit data pesanan dengan prefill otomatis sesuai ID. |
| 🔴 **Delete** | Hapus data pesanan dengan konfirmasi sebelum eksekusi. |
| 🟤 **Search** | Pencarian berdasarkan nama penumpang atau maskapai. |
| ⚪ **Pagination** | Menampilkan 5 data per halaman. |
| 🛡️ **Validasi & Sanitasi** | Menggunakan prepared statements untuk mencegah SQL Injection & XSS. |
| 💬 **Error Handling** | Pesan error informatif tanpa menampilkan stack trace. |

---

## 💻 Kebutuhan Sistem

- PHP versi **8.0** atau lebih baru  
- MySQL versi **5.7** atau lebih baru  
- Web Server: **XAMPP** atau **Laragon**  
- Web Browser modern (Chrome, Edge, Firefox)  
- Text Editor: **Visual Studio Code**

---

## ⚙️ Cara Instalasi dan Konfigurasi

1. **Clone atau salin folder project ke htdocs**
   ```bash
   C:\xampp\htdocs\tiket_app
   ```

2. **Buat database di phpMyAdmin**
   - Masuk ke `http://localhost/phpmyadmin`
   - Buat database baru bernama:  
     ```
     tiket_app
     ```

3. **Import tabel**
   Jika kamu punya file `tiket_app.sql`, import ke database tersebut.  
   Jika belum ada, kamu bisa membuat tabel manual:

   ```sql
   CREATE TABLE bookings (
       id INT AUTO_INCREMENT PRIMARY KEY,
       nama_penumpang VARCHAR(100),
       maskapai VARCHAR(100),
       tujuan VARCHAR(100),
       tanggal_berangkat DATE,
       harga DECIMAL(10,2),
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );
   ```

4. **Atur koneksi database di `config.php`**
   ```php
   <?php
   $conn = new mysqli("localhost", "root", "", "tiket_app");
   if ($conn->connect_error) {
       die("Koneksi gagal: " . $conn->connect_error);
   }
   ?>
   ```

5. **Jalankan server Apache dan MySQL di XAMPP**

6. **Akses aplikasi melalui browser**
   ```
   http://localhost/tiket_app/
   ```

---

## 📁 Struktur Folder

```
tiket_app/
│
├── config.php              # Koneksi database
├── functions.php           # Kumpulan fungsi database
├── header.php              # Template header halaman
├── footer.php              # Template footer halaman
│
├── index.php               # Halaman utama (Read + Search + Pagination)
├── create.php              # Tambah data pemesanan
├── edit.php                # Edit data pemesanan
├── detail.php              # Lihat detail pesanan
├── delete.php              # Hapus data pesanan
│
├── assets/
│   ├── img/
│   │   └── screenshot.png  # Screenshot tampilan aplikasi
│
└── README.md               # Dokumentasi proyek ini
```

---

## 🧾 Contoh Environment Config (`config.php`)

```php
<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "tiket_app";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
```

---

## 🖼️ Screenshot Aplikasi

Berikut contoh tampilan halaman utama aplikasi:


Tampilan halaman utama aplikasi pemesanan tiket pesawat:
![Halaman Utama](assets/img/ss1.png)
Tampilan Menu create
![Menu Create](assets/img/ss2.png)

---

## 🧑‍💻 Pengembang

**Nama:** Rasyid Al-Fajri  
**NIM:** 2209106097  
**Mata Kuliah:** Pemrograman Web  
**Judul Proyek:** Aplikasi CRUD Pemesanan Tiket Pesawat  
**Tanggal:** Oktober 2025

---

## 📜 Lisensi

Proyek ini dibuat untuk tujuan pembelajaran.  
Kamu bebas memodifikasi dan mengembangkan aplikasi ini untuk keperluan akademik.

---
