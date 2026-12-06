# TP10DPBO2526C1 — Tugas Praktikum 10 DPBO (Model-View-ViewModel / MVVM)

<div align="center">

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Architecture](https://img.shields.io/badge/Architecture-MVVM%20Pure%20HTML%20View-success?style=for-the-badge)
![Status](https://img.shields.io/badge/Status-Completed-brightgreen?style=for-the-badge)

</div>

## JANJI
> Saya **Najib Nurohman** dengan NIM **2509653** mengerjakan **Tugas Praktikum 10** dalam mata kuliah **Desain Pemrograman Berorientasi Objek (DPBO)** untuk keberkahan-Nya maka saya tidak akan melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

---

## Deskripsi Sistem

**EventTix** adalah aplikasi web **Sistem Manajemen Event & Tiket** berbasis **PHP Native** dan **MySQL/MariaDB** yang dibangun menggunakan pola arsitektur **Model-View-ViewModel (MVVM)** dengan pendekatan **Pure HTML View**.

Aplikasi ini mengelola empat entitas utama yang saling berelasi secara penuh dengan operasi **CRUD (Create, Read, Update, Delete)**:
1. **Kategori Event (`kategori`)**: Mengelola pengelompokan jenis event beserta deskripsinya (contoh: *Seminar & Workshop*, *Konser Musik*, *Kompetisi & Hackathon*, *Pameran Seni*).
2. **Event (`event`)**: Mengelola jadwal acara, lokasi, harga tiket, kuota peserta, serta relasi ke kategori event.
3. **Peserta (`peserta`)**: Mengelola data peserta (nama lengkap, email, nomor telepon).
4. **Pendaftaran Tiket (`pendaftaran`)**: Mengelola transaksi pemesanan tiket oleh peserta pada suatu event, lengkap dengan perhitungan otomatis **Total Bayar** (`jumlah_tiket * harga_tiket`), status pembayaran (*Pending*, *Lunas*, *Dibatalkan*), dan tanggal pendaftaran.

---

## Dokumentasi Demo Aplikasi

Berikut adalah rekaman demo penggunaan seluruh fitur CRUD pada aplikasi **EventTix**:

![Demo Aplikasi EventTix MVVM](dokumentasi/demo.gif)

---

## Desain Arsitektur MVVM (Pure HTML View)

Aplikasi ini memisahkan tanggung jawab menjadi tiga lapisan utama sesuai arsitektur **Model-View-ViewModel (MVVM)**:

```mermaid
flowchart LR
    User(["Pengguna (Browser)"]) <-->|"Aksi UI & Tampilan HTML"| View["View (Views/*.html)\nPure HTML + Placeholder {{...}}"]
    View <-->|"Data Binding\nfile_get_contents() & str_replace()"| ViewModel["ViewModel (ViewModels/*.php)\nState, Validasi & htmlspecialchars()"]
    ViewModel <-->|"Query & Hasil Data"| Model["Model (Models/*.php)\nPDO Prepared Statements"]
    Model <-->|"SQL CRUD"| DB[("MySQL Database\nevent_ticketing")]
```

### Pembagian Tanggung Jawab Lapisan
1. **Model (`project/Models/`)**
   - Bertanggung jawab atas seluruh komunikasi langsung ke database menggunakan **PDO Prepared Statements** (`KategoriModel`, `EventModel`, `PesertaModel`, `PendaftaranModel`).
   - Tidak mengetahui detail tampilan HTML.
2. **ViewModel (`project/ViewModels/`)**
   - Menjadi jembatan antara Model dan View (`BaseViewModel`, `KategoriViewModel`, `EventViewModel`, `PesertaViewModel`, `PendaftaranViewModel`).
   - Mengambil/mengirim data ke Model, memvalidasi input, memformat angka/mata uang dan badge status, melakukan sanitasi XSS dengan `htmlspecialchars()`, lalu melakukan **data binding** ke template HTML menggunakan `file_get_contents()` dan `str_replace()`.
3. **View (`project/Views/`)**
   - Berisi template **HTML murni** (`*.html`) tanpa satu pun tag `<?php ... ?>`.
   - Menggunakan placeholder seperti `{{rows}}`, `{{form_title}}`, `{{event_options}}`, dan `{{content}}` yang diisi otomatis oleh ViewModel.
4. **Entry Point & Router (`project/index.php`)**
   - Menangani parameter `entity` (`pendaftaran`, `event`, `peserta`, `kategori`) dan `action` (`list`, `create`, `store`, `edit`, `update`, `delete`), lalu mendelegasikan eksekusi ke ViewModel terkait.

---

## Skema Database & Relasi (`event_ticketing`)

Database memiliki **4 tabel** dan **3 relasi Primary Key – Foreign Key**:

```mermaid
erDiagram
    kategori ||--o{ event : "memiliki (id_kategori)"
    event ||--o{ pendaftaran : "dipesan pada (id_event)"
    peserta ||--o{ pendaftaran : "melakukan (id_peserta)"

    kategori {
        int id PK
        varchar nama_kategori
        varchar deskripsi
    }
    event {
        int id PK
        int id_kategori FK
        varchar nama_event
        date tanggal
        varchar lokasi
        int harga_tiket
        int kuota
    }
    peserta {
        int id PK
        varchar nama_peserta
        varchar email
        varchar no_telepon
    }
    pendaftaran {
        int id PK
        int id_event FK
        int id_peserta FK
        int jumlah_tiket
        enum status_pembayaran
        date tanggal_daftar
    }
```

---

## Struktur Repository

```text
TP10DPBO2526C1/
├── project/
│   ├── assets/
│   │   └── style.css                  # Stylesheet UI modern (dark theme)
│   ├── config/
│   │   └── database.php               # Konfigurasi koneksi PDO MySQL
│   ├── database/
│   │   └── event_ticketing.sql        # DDL 4 tabel & data awal (seed)
│   ├── Models/
│   │   ├── EventModel.php
│   │   ├── KategoriModel.php
│   │   ├── PendaftaranModel.php
│   │   └── PesertaModel.php
│   ├── ViewModels/
│   │   ├── BaseViewModel.php          # Helper escape(), loadTemplate(), bind(), renderLayout()
│   │   ├── EventViewModel.php
│   │   ├── KategoriViewModel.php
│   │   ├── PendaftaranViewModel.php
│   │   └── PesertaViewModel.php
│   ├── Views/
│   │   ├── event_form.html
│   │   ├── event_list.html
│   │   ├── kategori_form.html
│   │   ├── kategori_list.html
│   │   ├── layout.html
│   │   ├── pendaftaran_form.html
│   │   ├── pendaftaran_list.html
│   │   ├── peserta_form.html
│   │   └── peserta_list.html
│   └── index.php                      # Entry point & router aplikasi
├── dokumentasi/
│   └── demo.gif                       # Rekaman demo fitur CRUD aplikasi
└── README.md
```

---

## Cara Menjalankan Aplikasi

1. **Clone repository** atau download source code:
   ```bash
   git clone https://github.com/Anthrname/TP10DPBO2526C1.git
   cd TP10DPBO2526C1
   ```
2. **Import database**:
   - Buka **phpMyAdmin** (atau MySQL CLI), lalu import file `project/database/event_ticketing.sql`.
   - File SQL tersebut otomatis membuat database `event_ticketing`, 4 tabel berelasi, beserta data awalnya.
3. **Sesuaikan konfigurasi koneksi** (jika diperlukan):
   - Cek `project/config/database.php` (default: host `localhost`, dbname `event_ticketing`, username `root`, password `""`).
4. **Jalankan server PHP**:
   ```bash
   cd project
   php -S localhost:8000
   ```
   Atau salin folder `project/` ke dalam `C:\xampp\htdocs\` dan nyalakan Apache + MySQL di XAMPP Control Panel.
5. **Buka di browser**:
   - Akses `http://localhost:8000` (jika menggunakan `php -S`) atau `http://localhost/project` (jika menggunakan XAMPP `htdocs`).
