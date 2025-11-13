🗡️ Aplikasi Lelang Keris Nusantara – PHP & MySQL

Sistem lelang online untuk keris buatan empu Nusantara dengan fitur lengkap: pengelolaan keris, proses lelang, penawaran, pemilihan pemenang, dan transaksi antara empu dan pengguna.

📌 Daftar Isi

Tentang Aplikasi

Fitur Utama

Teknologi yang Digunakan

Struktur Database

Akun Default

Struktur Folder

Fitur & Alur Lelang

Instalasi

Konfigurasi

Screenshot

Lisensi

🧾 Tentang Aplikasi

Aplikasi Lelang Keris Nusantara adalah sistem lelang berbasis web yang memungkinkan:

Empu keris mengunggah keris

Menentukan waktu lelang

User melakukan penawaran

Empu menentukan pemenang

Sistem mencatat transaksi dan riwayat pemenang

Aplikasi ini dibangun untuk melestarikan budaya keris dengan sistem digital yang modern, aman, dan transparan.

🚀 Fitur Utama
👤 Manajemen User

Registrasi & login (Role: Admin, Empu, User)

Profil pengguna

Foto profil

🗡️ Fitur Empu

Tambah keris

Tambah lelang keris

Edit & hapus lelang

Melihat daftar penawaran

Memilih pemenang lelang

💰 Fitur User

Melihat daftar lelang

Detail keris & detail lelang

Melakukan penawaran (bid)

Melihat riwayat penawaran

Jika menang → menerima notifikasi

🏁 Proses Lelang

Jadwal lelang: tanggal, waktu mulai/akhir

Status otomatis: Belum dimulai, Sedang berlangsung, Berakhir

Penawaran tertinggi otomatis ditampilkan

Empu bisa memilih pemenang

📊 Admin

Mengelola user

Mengelola keris

Mengelola seluruh lelang

Melihat seluruh pemenang

🛠️ Teknologi yang Digunakan
Teknologi	Keterangan
PHP 8+	Backend
MySQL / MariaDB	Database
Bootstrap 5	UI Frontend
JavaScript / jQuery	Interaksi
HTML5 & CSS3	Tampilan
Laragon / XAMPP	Server lokal
🗄️ Struktur Database (Ringkas)
tb_user
Field	Tipe	Keterangan
user_id	INT	Primary Key
nama_lengkap	VARCHAR	Nama
email	VARCHAR	Login
password	VARCHAR	Password hash
role	ENUM(admin, empu, user)	Level user
tb_keris
Field	Tipe	Keterangan
keris_id	INT	Primary Key
empu_id	INT	Pembuat
nama_keris	VARCHAR	Nama keris
deskripsi	TEXT	Penjelasan
harga_awal	DECIMAL	Harga dasar
foto	VARCHAR	Gambar keris
tb_lelang
Field	Tipe	Keterangan
lelang_id	INT	PK
keris_id	INT	FK
tanggal_lelang	DATE	
waktu_mulai	TIME	
waktu_selesai	TIME	
status	ENUM	Status lelang
tb_penawaran
Field	Tipe	Keterangan
penawaran_id	INT	PK
lelang_id	INT	FK
user_id	INT	FK
harga_tawaran	DECIMAL	Bid
waktu_tawar	DATETIME	Waktu
tb_pemenang
Field	Tipe	Keterangan
pemenang_id	INT	PK
lelang_id	INT	FK
user_id	INT	Pemenang
harga_menang	DECIMAL	Harga akhir
🔑 Akun Default
Admin

Email: admin@lelang.com

Password: gunakan password yang di-hash pada database

Empu
Nama	Email
Empu Kelling	empu.kelling@gmail.com

Empu Barata	empu.barata@gmail.com

Password sama dengan hash default pada SQL.

User

email: zaxkyy@gmail.com

📂 Struktur Folder
/project-root
│── assets/
│   ├── css/
│   ├── images/
│── uploads/           # Foto keris
│── config.php
│── login.php
│── register.php
│── lelang.php
│── lelang_detail.php
│── tambah_lelang.php
│── daftar_lelang_empu.php
│── proses_bid.php
│── pilih_pemenang.php
│── daftar_pemenang.php
│── profil.php
│── navbar.php
│── footer.php

🔁 Fitur & Alur Lelang
1️⃣ Empu memasukkan keris

→ Upload foto
→ Isi detail keris

2️⃣ Empu membuat jadwal lelang

→ Pilih keris
→ Tentukan waktu mulai/selesai
→ Lelang tampil di halaman utama

3️⃣ User melakukan penawaran

→ Hanya saat lelang sedang berlangsung
→ Sistem otomatis menyimpan penawaran tertinggi

4️⃣ Lelang berakhir

→ Empu memilih pemenang
→ Data masuk ke tb_pemenang

5️⃣ User dapat melihat status

→ Menang/kalah
→ Riwayat penawaran

⚙️ Instalasi
1. Clone / Download project
git clone https://github.com/username/lelang-keris.git

2. Import database

Buka phpMyAdmin

Buat database db_lelang_keris

Import file SQL

3. Edit config.php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_lelang_keris";

4. Jalankan server

Laragon / XAMPP → start Apache & MySQL

Buka di browser:

http://localhost/lelang/

📸 Screenshot

(Kamu bisa tambahkan screenshot tampilan di sini)

📜 Lisensi

Proyek ini bersifat open-source dan dapat digunakan untuk keperluan pendidikan, tugas kampus, atau pengembangan sistem lelang.
