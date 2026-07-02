Oke, saya tambahkan bagian **SOAP Usage + Cara Akses** ke README kamu supaya lengkap dan terlihat “siap tugas”.

Langsung copy versi final ini 👇

---

# 📘 SISTEM BUKU TAMU (PHP + MySQL + SOAP)

---

## 📌 Deskripsi Proyek

Sistem ini merupakan aplikasi Buku Tamu berbasis web menggunakan PHP dan MySQL yang juga mendukung Web Service SOAP untuk komunikasi antar sistem.

Pengguna dapat menambahkan data tamu seperti nama, instansi, keperluan, tanggal, dan jam kunjungan yang kemudian disimpan ke database.

---

## 🧱 Teknologi yang Digunakan

- PHP Native
- MySQL / phpMyAdmin
- SOAP (Simple Object Access Protocol)
- Apache (XAMPP)
- HTML

---

## 📂 Struktur Folder

```text id="structure1"
buku_tamu/
│
├── app/
├── public/
│     ├── index.php
│     ├── soap_server.php
│     ├── soap_client.php
│
├── DatabaseuntukDiinstal/
│     └── db_buku_tamu.sql
│
├── README.md
```

---

# 🟢 CARA INSTALASI DATABASE

1. Buka phpMyAdmin
2. Buat database:

```text id="db1"
db_buku_tamu
```

3. Import file:

```text id="db2"
DatabaseuntukDiinstal/db_buku_tamu.sql
```

---

# 🚀 CARA MENJALANKAN APLIKASI

## ✔ Jalankan XAMPP

- Apache → Start
- MySQL → Start

## ✔ Akses Aplikasi

```text id="url1"
http://localhost/buku_tamu/public
```

---

# 🔌 PENGGUNAAN SOAP (WEB SERVICE)

Sistem ini menyediakan SOAP Web Service untuk menambahkan data buku tamu dari aplikasi lain.

---

## 📌 SOAP SERVER (URL Akses)

```text id="soap1"
http://localhost/buku_tamu/public/soap_server.php
```

Server ini digunakan untuk menerima request dari client.

---

## 📌 METHOD SOAP

Method yang tersedia:

```text id="soap2"
tambahTamu
```

Parameter:

- nama
- instansi
- keperluan
- tanggal
- jam

---

## 📌 CONTOH SOAP CLIENT (PHP)

```php id="soapclient1"
$client = new SoapClient(null, [
    'location' => 'http://localhost/buku_tamu/public/soap_server.php',
    'uri'      => 'http://localhost/soap',
    'trace'    => 1
]);

$response = $client->tambahTamu(
    "Ririn",
    "Guru BK",
    "Membaca Buku",
    "2026-01-23",
    "10:00"
);

echo $response;
```

---

# 🧠 CARA KERJA SOAP

1. Client mengirim request ke SOAP Server
2. Data dikirim dalam format SOAP XML (otomatis)
3. Server menerima request dan memproses data
4. Data disimpan ke database MySQL
5. Server mengirim response kembali ke client

---

# 📊 FITUR SISTEM

- Tambah data buku tamu
- Lihat data tamu
- Edit data tamu
- Hapus data tamu
- Integrasi SOAP Web Service

---

# 💾 DATABASE

File database:

```text id="dbfile"
DatabaseuntukDiinstal/db_buku_tamu.sql
```

---

# 🎯 TUJUAN SISTEM

Sistem ini dibuat untuk mempermudah pencatatan buku tamu secara digital serta menyediakan layanan integrasi antar sistem menggunakan SOAP Web Service.

---
