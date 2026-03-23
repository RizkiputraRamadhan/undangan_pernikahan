CREATE DATABASE IF NOT EXISTS undangan_wedding;
USE undangan_wedding;

CREATE TABLE IF NOT EXISTS setting (
    id INT PRIMARY KEY AUTO_INCREMENT,

    -- Nama Pengantin Pria
    nama_pria VARCHAR(100) DEFAULT 'Akmal',
    nama_lengkap_pria VARCHAR(150) DEFAULT 'Akmal Maulana',
    anak_ke_pria VARCHAR(10) DEFAULT '5',
    ayah_pria VARCHAR(100) DEFAULT 'Abdul',
    ibu_pria VARCHAR(100) DEFAULT 'Aisyah',

    -- Nama Pengantin Wanita
    nama_wanita VARCHAR(100) DEFAULT 'Lisa',
    nama_lengkap_wanita VARCHAR(150) DEFAULT 'Savira Alisa',
    anak_ke_wanita VARCHAR(10) DEFAULT '2',
    ayah_wanita VARCHAR(100) DEFAULT 'Hasan',
    ibu_wanita VARCHAR(100) DEFAULT 'Sumiati',

    -- Tanggal & Acara
    tanggal_akad DATE DEFAULT '2024-12-13',
    hari_akad VARCHAR(20) DEFAULT 'Jum''at',
    lokasi_akad VARCHAR(200) DEFAULT 'Aula Mesjid Hasanudin Majedi',

    tanggal_resepsi DATE DEFAULT '2024-12-14',
    hari_resepsi VARCHAR(20) DEFAULT 'Jum''at',
    lokasi_resepsi VARCHAR(200) DEFAULT 'Aula Mesjid Hasanudin Majedi',

    -- Maps
    maps_link VARCHAR(300) DEFAULT 'https://maps.app.goo.gl/bfHoRo7eZEJXEDiA8',

    -- Rekening 1
    bank1 VARCHAR(50) DEFAULT 'BRI',
    no_rekening1 VARCHAR(50) DEFAULT '11211211',
    nama_rekening1 VARCHAR(100) DEFAULT 'Akmal',

    -- Rekening 2
    bank2 VARCHAR(50) DEFAULT 'BCA',
    no_rekening2 VARCHAR(50) DEFAULT '1234567890',
    nama_rekening2 VARCHAR(100) DEFAULT 'Akmal',

    -- Email
    email VARCHAR(150) DEFAULT 'email@example.com',

    -- Media
    musik VARCHAR(300) DEFAULT 'Assets/music/musik.mp3',
    foto_depan VARCHAR(300) DEFAULT 'Assets/images/Pengantin.jpg',
    foto_pria VARCHAR(300) DEFAULT 'Assets/images/pengantin pria.jpg',
    foto_wanita VARCHAR(300) DEFAULT 'Assets/images/pengantin wanita.jpeg'
);

INSERT INTO setting (id) VALUES (1);

-- Tabel galeri terpisah
CREATE TABLE IF NOT EXISTS galeri (
    id INT PRIMARY KEY AUTO_INCREMENT,
    path VARCHAR(300) NOT NULL,
    urutan INT DEFAULT 0
);

INSERT INTO galeri (path, urutan) VALUES
('Assets/images/Pengantin.jpg', 1),
('Assets/images/pengantin pria.jpg', 2),
('Assets/images/pengantin wanita.jpeg', 3);
