# 📚 Digital Library Management System

Sistem Manajemen Buku Perpustakaan Digital berbasis Laravel yang digunakan untuk mengelola data buku secara digital.  
Project ini dibuat untuk memenuhi tugas mata kuliah Pemrograman Web Framework menggunakan Laravel.

---

## ✨ Fitur Utama

- Menampilkan daftar buku
- Menambahkan data buku
- Mengedit data buku
- Menghapus data buku
- Validasi input form
- Menggunakan konsep MVC Laravel
- Migration database

---

## 🛠️ Teknologi yang Digunakan

- Laravel
- PHP
- MySQL
- Bootstrap / Tailwind CSS
- Composer

---

## 📂 Struktur MVC

### Model
- Book.php

### Controller
- BookController.php

### View
- index.blade.php
- create.blade.php
- edit.blade.php

---

## ⚙️ Cara Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/Yann9Scnd/Manangement-Perpustakaan-Digital.git
```

### 2. Masuk ke Folder Project

```bash
cd NAMA-REPO
```

### 3. Install Dependency

```bash
composer install
```

### 4. Copy File Environment

```bash
cp .env.example .env
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Konfigurasi Database

Edit file `.env`

```env
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=
```

### 7. Jalankan Migration

```bash
php artisan migrate
```

### 8. Jalankan Server Laravel

```bash
php artisan serve
```

Akses di browser:

```bash
http://127.0.0.1:8000
```

---

## 📸 Screenshot Fitur

### Halaman Daftar Buku
![alt text](image.png)
### Form Tambah Buku
![alt text](image-1.png)

### Form Edit Buku
![alt text](image-2.png)

---

## 📌 Implementasi Tugas

✅ Migration  
✅ Model  
✅ Controller  
✅ CRUD  
✅ Validasi Input  
✅ MVC Laravel  
✅ Dokumentasi README

---

## 👨‍💻 Author

Nama : Yann  
Project : Digital Library Management System