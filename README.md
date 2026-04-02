proses pembuatan Database:

CREATE DATABASE komunitas_kucing;
USE komunitas_kucing;

CREATE TABLE pendaftaran (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    tgl_lahir DATE NOT NULL,
    umur VARCHAR(20) NOT NULL,
    gender VARCHAR(10) NOT NULL,
    hobi VARCHAR(255),
    asal VARCHAR(100),
    alasan TEXT
);
