# Database Connection & Delete Data (PHP MySQL)

## Project ini merupakan contoh **koneksi database dan fitur hapus data (DELETE)** sederhana menggunakan **PHP dan MySQL**. Cocok untuk latihan dasar CRUD, khususnya memahami cara menghubungkan PHP ke database dan menghapus data berdasarkan ID.

## ✨ Fitur

- Koneksi PHP ke database MySQL
- Menampilkan data dari database
- Menghapus data berdasarkan ID
- Konfirmasi sebelum proses delete
- Kode sederhana dan mudah dipahami

---

## 🛠️ Teknologi yang Digunakan

- **PHP (Native)**
- **MySQL / InnoDB**
- **HTML & CSS**
- **XAMPP / Laragon** (server lokal)

---

## 📁 Struktur Folder

```
Connection/
├── Admin/
│   ├── delete-data.php
│   └── Mahasiswa.php
├── Config/
│   └── Connection.php
├── Index.php
├── mahasiswa.sql
└── README.md
```

---

## 🗄️ Struktur Database

### Import Database

1. Buka **phpMyAdmin**
2. Buat database baru (contoh: `mahasiswa`)
3. Import file `mahasiswa.sql`

### Contoh Struktur Tabel

| Field      | Tipe    | Keterangan              |
| ---------- | ------- | ----------------------- |
| id         | int     | Primary Key             |
| npm        | int     | Nomor induk Mahasiswa   |
| nama       | varchar | Nama Mahasiswa          |
| no_telepon | varchar | Nomor telepon Mahasiswa |

---

## ⚙️ Konfigurasi Koneksi Database

Edit file:

```
config/koneksi.php
```

Contoh konfigurasi:

```php
$koneksi = mysqli_connect("localhost", "root", "", "mahasiswa");
```

---

## ▶️ Cara Menjalankan Project

1. Ekstrak folder `Connection`
2. Pindahkan ke folder:
   ```
   xampp/htdocs/
   ```
3. Jalankan **Apache & MySQL** di XAMPP
4. Buka browser dan akses:
   ```
   http://localhost/Connection
   ```

---

## 🧩 Cara Kerja Delete Data

- Data ditampilkan pada `Mahasiswa.php`
- Tombol **Hapus** mengirimkan parameter `id`
- File `delete-data.php` mengeksekusi query DELETE
- Setelah data terhapus, halaman diarahkan kembali ke `Mahasiswa.php`

---

## 📌 Catatan Penting

- Pastikan parameter `id` tervalidasi
- Untuk project lanjutan, disarankan menggunakan:
  - **Prepared Statement**
  - **SweetAlert** untuk konfirmasi hapus

---

## 🎯 Tujuan Pembelajaran

- Memahami koneksi PHP ke MySQL
- Menggunakan query DELETE
- Dasar implementasi CRUD PHP

---

## 👨‍💻 Author

Dzakwan Saputra
