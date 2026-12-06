# Tugas Praktikum 10 DPBO — Sistem Manajemen Event & Tiket (MVVM PHP Native)

## JANJI
> Saya **Najib Nurohman** dengan NIM **2509653** mengerjakan **Tugas Praktikum 10** dalam mata kuliah **Desain Pemrograman Berorientasi Objek (DPBO)** untuk keberkahan-Nya maka saya tidak akan melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

---

Aplikasi web **Sistem Manajemen Event & Tiket (EventTix)** berbasis **PHP Native** dengan pola arsitektur **Model-View-ViewModel (MVVM)** menggunakan **Pure HTML View** (`Views/*.html` tanpa tag `<?php ... ?>`) dan data binding di ViewModel melalui `file_get_contents()`, `str_replace()`, serta sanitasi `htmlspecialchars()`.

## Struktur Repository

```text
TP10DPBO.../
├── project/
│   ├── assets/
│   │   └── style.css
│   ├── config/
│   │   └── database.php
│   ├── database/
│   │   └── event_ticketing.sql
│   ├── Models/
│   │   ├── EventModel.php
│   │   ├── KategoriModel.php
│   │   ├── PendaftaranModel.php
│   │   └── PesertaModel.php
│   ├── ViewModels/
│   │   ├── BaseViewModel.php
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
│   └── index.php
├── dokumentasi/
└── README.md
```

## Skema Database (`event_ticketing`)

Terdiri dari **4 tabel** dengan **3 relasi Foreign Key**:

1. **`kategori`**: `id` (PK), `nama_kategori`, `deskripsi`
2. **`event`**: `id` (PK), `id_kategori` (FK -> `kategori.id`), `nama_event`, `tanggal`, `lokasi`, `harga_tiket`, `kuota`
3. **`peserta`**: `id` (PK), `nama_peserta`, `email`, `no_telepon`
4. **`pendaftaran`**: `id` (PK), `id_event` (FK -> `event.id`), `id_peserta` (FK -> `peserta.id`), `jumlah_tiket`, `status_pembayaran`, `tanggal_daftar`

Semua tabel mendukung operasi **CRUD (Create, Read, Update, Delete)** secara penuh.

## Cara Menjalankan

1. Import file `project/database/event_ticketing.sql` ke MySQL / phpMyAdmin.
2. Pastikan konfigurasi koneksi di `project/config/database.php` sesuai dengan kredensial MySQL Anda (default XAMPP: host `localhost`, user `root`, password kosong `""`).
3. Jalankan PHP built-in server dari dalam folder `project/`:
   ```bash
   cd project
   php -S localhost:8000
   ```
   atau letakkan folder `project` di `htdocs` XAMPP dan akses melalui browser.
4. Buka `http://localhost:8000` di browser.
