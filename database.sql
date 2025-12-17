CREATE TABLE pengurusan (
    no_daftar VARCHAR(50) PRIMARY KEY,
    nama_pemohon VARCHAR(100),
    hari_datang VARCHAR(20),
    tanggal_datang DATE,
    berkas_akte TINYINT(1) DEFAULT 0,
    berkas_ijazah TINYINT(1) DEFAULT 0,
    berkas_kk TINYINT(1) DEFAULT 0,
    pengambilan ENUM('sendiri','kuasa'),
    keterangan TEXT
);