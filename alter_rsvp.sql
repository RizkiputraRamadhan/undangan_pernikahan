USE undangan_wedding;

CREATE TABLE IF NOT EXISTS rsvp (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(150) NOT NULL,
    kehadiran ENUM('Hadir', 'Tidak Hadir') NOT NULL,
    ucapan TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
