CREATE DATABASE IF NOT EXISTS event_ticketing;
USE event_ticketing;

-- Tabel 1: kategori
CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi VARCHAR(255) NOT NULL
);

-- Tabel 2: event (Relasi FK -> kategori)
CREATE TABLE IF NOT EXISTS event (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_kategori INT NOT NULL,
    nama_event VARCHAR(150) NOT NULL,
    tanggal DATE NOT NULL,
    lokasi VARCHAR(150) NOT NULL,
    harga_tiket INT NOT NULL DEFAULT 0,
    kuota INT NOT NULL DEFAULT 50,
    CONSTRAINT fk_event_kategori FOREIGN KEY (id_kategori) REFERENCES kategori(id) ON DELETE CASCADE ON UPDATE CASCADE
);

-- Tabel 3: peserta
CREATE TABLE IF NOT EXISTS peserta (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_peserta VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL,
    no_telepon VARCHAR(30) NOT NULL
);

-- Tabel 4: pendaftaran (Relasi FK -> event & peserta)
CREATE TABLE IF NOT EXISTS pendaftaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_event INT NOT NULL,
    id_peserta INT NOT NULL,
    jumlah_tiket INT NOT NULL DEFAULT 1,
    status_pembayaran ENUM('Pending', 'Lunas', 'Dibatalkan') NOT NULL DEFAULT 'Pending',
    tanggal_daftar DATE NOT NULL,
    CONSTRAINT fk_pendaftaran_event FOREIGN KEY (id_event) REFERENCES event(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_pendaftaran_peserta FOREIGN KEY (id_peserta) REFERENCES peserta(id) ON DELETE CASCADE ON UPDATE CASCADE
);

-- Data Awal: kategori
INSERT INTO kategori (nama_kategori, deskripsi) VALUES
('Seminar & Workshop', 'Acara edukasi, pelatihan teknis, dan seminar pengembangan diri.'),
('Konser Musik', 'Pertunjukan musik live, festival band, dan konser akustik.'),
('Kompetisi & Hackathon', 'Lomba pemrograman, desain UI/UX, dan inovasi teknologi.'),
('Pameran Seni', 'Ekshibisi karya seni rupa, fotografi, dan instalasi kreatif.');

-- Data Awal: event
INSERT INTO event (id_kategori, nama_event, tanggal, lokasi, harga_tiket, kuota) VALUES
(1, 'Workshop Fullstack PHP & Arsitektur MVVM', '2026-12-20', 'Auditorium FPMIPA UPI', 50000, 100),
(2, 'Senja Harmoni Acoustic Night', '2026-12-24', 'Lapangan Gymnasium Bandung', 120000, 300),
(3, 'UPI Tech Hackathon 2026', '2027-01-10', 'Gedung Achmad Sanusi', 75000, 80),
(4, 'Pameran Visual Digital Nusantara', '2027-01-18', 'Galeri Seni Braga', 35000, 150);

-- Data Awal: peserta
INSERT INTO peserta (nama_peserta, email, no_telepon) VALUES
('Aulia Rahman', 'aulia.rahman@upi.edu', '081234567890'),
('Nadia Putri', 'nadia.putri@gmail.com', '082198765432'),
('Rizky Pratama', 'rizky.pratama@yahoo.com', '085712349876'),
('Siti Nurhaliza', 'siti.nur@upi.edu', '089654321098');

-- Data Awal: pendaftaran
INSERT INTO pendaftaran (id_event, id_peserta, jumlah_tiket, status_pembayaran, tanggal_daftar) VALUES
(1, 1, 2, 'Lunas', '2026-12-01'),
(2, 2, 1, 'Pending', '2026-12-02'),
(3, 3, 3, 'Lunas', '2026-12-03'),
(1, 4, 1, 'Dibatalkan', '2026-12-04');
