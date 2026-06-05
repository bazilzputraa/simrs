-- SIMRS — Data Awal (Seed)
-- Jalankan setelah schema.sql
-- ============================================================

BEGIN;

-- -----------------------------------------------------------
-- ROLES
-- -----------------------------------------------------------
INSERT INTO roles (kode, nama, deskripsi) VALUES
('admin',      'Administrator',      'Akses penuh ke seluruh sistem'),
('dokter',     'Dokter',             'Mengelola rekam medis, resep, tindakan'),
('perawat',    'Perawat',            'Membantu pelayanan pasien'),
('farmasi',    'Petugas Farmasi',    'Mengelola obat dan resep'),
('pendaftaran','Petugas Pendaftaran','Mendaftarkan pasien'),
('kasir',      'Kasir',              'Mengelola pembayaran'),
('laborat',    'Petugas Laboratorium','Mengelola pemeriksaan laboratorium'),
('radiologi',  'Petugas Radiologi',  'Mengelola pemeriksaan radiologi'),
('manajemen',  'Manajemen',          'Melihat laporan dan analisis');

-- -----------------------------------------------------------
-- USERS (password ada di komentar)
-- -----------------------------------------------------------
INSERT INTO users (username, password, email, role_id) VALUES
-- admin123
('admin',    '$2y$10$8LriD2zZsANfdaZPZr6/XeEnfL2t5UnIUW88CnYLvcgCLuDP2wpmq', 'admin@simrs.com',     1),
-- dokter123
('dokter1',  '$2y$10$lXiOxfZs15ZoFZuMbMiHK.20QP9wflmdThIPBoyyUl0mBQ3uQDI8i', 'andi@simrs.com',      2),
('dokter2',  '$2y$10$lXiOxfZs15ZoFZuMbMiHK.20QP9wflmdThIPBoyyUl0mBQ3uQDI8i', 'sari@simrs.com',      2),
('dokter3',  '$2y$10$lXiOxfZs15ZoFZuMbMiHK.20QP9wflmdThIPBoyyUl0mBQ3uQDI8i', 'budi@simrs.com',      2),
-- perawat123
('perawat1', '$2y$10$T8.rXp2Vl4jwBNlo0gpcju9ph3wNkHKSo3eh4xvJSY/g4yjcHvjju', 'siti@simrs.com',      3),
('perawat2', '$2y$10$T8.rXp2Vl4jwBNlo0gpcju9ph3wNkHKSo3eh4xvJSY/g4yjcHvjju', 'rini@simrs.com',      3),
-- farmasi123
('farmasi1', '$2y$10$t47rmEWAwk59zEVOsZF8f.mVZK/dWIlxhWTYkbguijXt4KJZ1yIZa', 'ahmad@simrs.com',     4),
-- daftar123
('daftar1',  '$2y$10$Ym4Dmm28fWmoY9eRmfAdGOVHY/i.E8c7tr9z82.2gqaakpuLdtCkm', 'dewi@simrs.com',      5),
('daftar2',  '$2y$10$Ym4Dmm28fWmoY9eRmfAdGOVHY/i.E8c7tr9z82.2gqaakpuLdtCkm', 'agus@simrs.com',      5),
-- kasir123
('kasir1',   '$2y$10$JKA6I/D5P2Sp5j/MpxDpou6R0sPk3YrVzj7l4KzDf8aO1JJaqMJLO', 'rina@simrs.com',      6),
-- lab123
('lab1',     '$2y$10$Gmm4j6RkEenSiGy.GIyhXO9y7UtXjFuf1VIJaYaxzgkleoz4FCMee', 'fitri@simrs.com',     7),
('lab2',     '$2y$10$Gmm4j6RkEenSiGy.GIyhXO9y7UtXjFuf1VIJaYaxzgkleoz4FCMee', 'dian@simrs.com',      7),
-- rad123
('rad1',     '$2y$10$aMCYKW.IkI9L9xqJgVOAQuj7RfR88KBq6iCTWgqQv8mbtiW3xnRfy', 'hendra@simrs.com',    8),
-- manajemen123
('manajemen1','$2y$10$Aq.Xhz4LRVG2IOxUaSQL6.WdFDGOt5umMrAgjsb1jjCe2Kf72Ns2i','bambang@simrs.com',   9);

-- -----------------------------------------------------------
-- USER PROFILES
-- -----------------------------------------------------------
INSERT INTO user_profiles (user_id, nama_lengkap, nik, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, no_telp) VALUES
(1, 'Administrator',         '3171010101900001', 'Jakarta', '1990-01-01', 'L', 'Jl. Merdeka No.1, Jakarta', '081211111111'),
(2, 'dr. Andi Pratama',      '3171010101850002', 'Bandung', '1985-03-15', 'L', 'Jl. Diponegoro No.10, Bandung', '081222222222'),
(3, 'dr. Sari Dewi',         '3171010102900003', 'Surabaya','1990-07-20', 'P', 'Jl. Raya No.25, Surabaya', '081233333333'),
(4, 'dr. Budi Santoso',      '3171010101880004', 'Medan',   '1988-11-10', 'L', 'Jl. Sehat No.5, Medan', '081244444444'),
(5, 'Siti Rahmawati',        '3171010102950005', 'Semarang','1995-04-05', 'P', 'Jl. Mawar No.8, Semarang', '081255555555'),
(6, 'Rini Kusuma',           '3171010102980006', 'Yogyakarta','1998-08-12','P', 'Jl. Melati No.12, Yogya', '081266666666'),
(7, 'Ahmad Fauzi, S.Farm',  '3171010101920007', 'Jakarta', '1992-02-28', 'L', 'Jl. Kenanga No.3, Jakarta', '081277777777'),
(8, 'Dewi Sartika',          '3171010102960008', 'Bogor',   '1996-06-15', 'P', 'Jl. Anggrek No.7, Bogor', '081288888888'),
(9, 'Agus Suprapto',         '3171010102930009', 'Tangerang','1993-09-22','L', 'Jl. Flamboyan No.2, Tangerang', '081299999999'),
(10,'Rina Marlina',          '3171010102970010', 'Depok',   '1997-01-30', 'P', 'Jl. Tulip No.4, Depok', '081200000001'),
(11,'Fitri Handayani, A.Md', '3171010102940011', 'Jakarta', '1994-12-10', 'P', 'Jl. Kamboja No.6, Jakarta', '081200000002'),
(12,'Dian Pertiwi',          '3171010102990012', 'Bandung', '1999-05-18', 'P', 'Jl. Bougenville No.9, Bandung', '081200000003'),
(13,'Hendra Gunawan, A.Md',  '3171010101910013', 'Surabaya','1991-03-08','L', 'Jl. Sakura No.11, Surabaya', '081200000004'),
(14,'Bambang Susilo',        '3171010101860014', 'Jakarta', '1986-10-01', 'L', 'Jl. Sudirman No.15, Jakarta', '081200000005');

-- -----------------------------------------------------------
-- POLI
-- -----------------------------------------------------------
INSERT INTO poli (kode, nama, lokasi, keterangan) VALUES
('POL-UMU', 'Poli Umum',       'Gedung A Lt.1', 'Pelayanan umum'),
('POL-GIG', 'Poli Gigi',       'Gedung A Lt.2', 'Pelayanan gigi dan mulut'),
('POL-MAT', 'Poli Mata',       'Gedung A Lt.2', 'Pelayanan kesehatan mata'),
('POL-ANK', 'Poli Anak',       'Gedung B Lt.1', 'Pelayanan kesehatan anak'),
('POL-KND', 'Poli Kandungan',  'Gedung B Lt.1', 'Pelayanan kandungan & kebidanan'),
('POL-DLM', 'Poli Penyakit Dalam','Gedung A Lt.3','Pelayanan penyakit dalam'),
('POL-BDH', 'Poli Bedah',      'Gedung B Lt.2', 'Pelayanan bedah umum'),
('POL-JNT', 'Poli Jantung',    'Gedung C Lt.1', 'Pelayanan jantung'),
('POL-SRF', 'Poli Saraf',      'Gedung C Lt.1', 'Pelayanan saraf'),
('POL-THT', 'Poli THT',        'Gedung A Lt.2', 'Pelayanan telinga, hidung, tenggorokan'),
('POL-KLT', 'Poli Kulit',      'Gedung B Lt.3', 'Pelayanan kulit & kelamin'),
('POL-ORT', 'Poli Orthopedi',  'Gedung C Lt.2', 'Pelayanan tulang & sendi'),
('POL-JIW', 'Poli Jiwa',       'Gedung C Lt.3', 'Pelayanan kesehatan jiwa');

-- -----------------------------------------------------------
-- DOKTER
-- -----------------------------------------------------------
INSERT INTO dokter (kode, user_id, poli_id, nama, sip, spesialisasi, tarif) VALUES
('DOC-001', 2, 1,  'dr. Andi Pratama',    'SIP-001/2024', 'Dokter Umum',            100000),
('DOC-002', 3, 6,  'dr. Sari Dewi',       'SIP-002/2024', 'Sp.PD (Penyakit Dalam)', 200000),
('DOC-003', 4, 8,  'dr. Budi Santoso',    'SIP-003/2024', 'Sp.JP (Jantung)',        300000),
('DOC-004', NULL, 2,  'drg. Maya Anggraini', 'SIP-004/2024', 'Sp.BM (Gigi Mulut)',   150000),
('DOC-005', NULL, 3,  'dr. Rizky Fadhilah',  'SIP-005/2024', 'Sp.M (Mata)',          175000),
('DOC-006', NULL, 4,  'dr. Lina Marlina',     'SIP-006/2024', 'Sp.A (Anak)',          175000),
('DOC-007', NULL, 5,  'dr. Hj. Nurul Hidayah','SIP-007/2024', 'Sp.OG (Kandungan)',    250000),
('DOC-008', NULL, 7,  'dr. Hendra Wijaya',   'SIP-008/2024', 'Sp.B (Bedah Umum)',    250000),
('DOC-009', NULL, 9,  'dr. Ikrar Sp.S',      'SIP-009/2024', 'Sp.S (Saraf)',         225000),
('DOC-010', NULL, 10, 'dr. Fajar Nugroho',    'SIP-010/2024', 'Sp.THT-KL',            150000);

-- -----------------------------------------------------------
-- PERAWAT
-- -----------------------------------------------------------
INSERT INTO perawat (kode, user_id, nama, nik, spesialisasi) VALUES
('PRW-001', 5,  'Siti Rahmawati',  '3171010102950005', 'Perawat Umum'),
('PRW-002', 6,  'Rini Kusuma',     '3171010102980006', 'Perawat Umum'),
('PRW-003', NULL, 'Dian Permatasari','3171010102970015', 'Perawat Gigi'),
('PRW-004', NULL, 'Rudi Hermawan',   '3171010102960016', 'Perawat Bedah');

-- -----------------------------------------------------------
-- PASIEN
-- -----------------------------------------------------------
INSERT INTO pasien (no_rm, nik, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, golongan_darah, alamat, no_telp, pekerjaan, status_pernikahan, nama_ibu, asuransi) VALUES
('RM-202401-0001', '3273012508900001', 'Ahmad Fauzi',      'Jakarta',    '1990-08-25', 'L', 'O', 'Jl. Cempaka No.15, Jakarta',     '081311111111', 'Karyawan',     'Kawin',   'Siti Aminah',    'BPJS'),
('RM-202401-0002', '3273011507850002', 'Siti Nurhaliza',   'Bandung',    '1985-07-15', 'P', 'A', 'Jl. Mawar No.22, Bandung',      '081322222222', 'Ibu Rumah Tangga', 'Kawin', 'Fatimah',        'BPJS'),
('RM-202401-0003', '3273011011920003', 'Bambang Suprapto', 'Semarang',   '1992-11-10', 'L', 'B', 'Jl. Melati No.8, Semarang',     '081333333333', 'Wiraswasta',   'Kawin',   'Sri Wahyuni',    'Umum'),
('RM-202401-0004', '3273012005990004', 'Dewi Anggraini',   'Surabaya',   '1999-05-20', 'P', 'AB','Jl. Kenanga No.5, Surabaya',    '081344444444', 'Mahasiswa',    'Belum Kawin', 'Kartika', NULL),
('RM-202402-0005', '3273010101830005', 'H. M. Ramdhan',    'Jakarta',    '1983-01-01', 'L', 'A', 'Jl. Diponegoro No.1, Jakarta',  '081355555555', 'PNS',          'Kawin',   'Rohimah',        'BPJS'),
('RM-202402-0006', '3273013006930006', 'Rina Marlina',     'Bogor',      '1993-06-30', 'P', 'O', 'Jl. Anggrek No.12, Bogor',      '081366666666', 'Guru',         'Kawin',   'Siti Maryam',    'Umum'),
('RM-202403-0007', '3273012211800007', 'Dr. Agus Hermawan', 'Yogyakarta','1980-11-22', 'L', 'B', 'Jl. Jendral Sudirman No.45',    '081377777777', 'Dosen',        'Kawin',   'Suhartini',      'BPJS'),
('RM-202403-0008', '3273010504980008', 'Fitriani',         'Medan',      '1998-04-05', 'P', 'A', 'Jl. Flamboyan No.3, Medan',     '081388888888', 'Mahasiswa',    'Belum Kawin', 'Rosmawati', NULL),
('RM-202404-0009', '3273011810750009', 'H. Sutrisno',      'Solo',       '1975-12-18', 'L', 'O', 'Jl. Merbabu No.7, Solo',        '081399999999', 'Pengusaha',    'Kawin',   'Sumini',         'Asuransi Swasta'),
('RM-202404-0010', '3273010808020010', 'Ani Rahmawati',    'Tangerang',  '2002-08-08', 'P', 'AB','Jl. Tulip No.10, Tangerang',    '081300000001', 'Pelajar',      'Belum Kawin', 'Dewi', NULL);

-- -----------------------------------------------------------
-- KATEGORI OBAT
-- -----------------------------------------------------------
INSERT INTO kategori_obat (nama, keterangan) VALUES
('Analgesik',     'Obat pereda nyeri'),
('Antibiotik',    'Obat anti infeksi bakteri'),
('Antihipertensi','Obat tekanan darah tinggi'),
('Antidiabetes',  'Obat diabetes mellitus'),
('Antipiretik',   'Obat penurun panas'),
('Antasida',      'Obat maag'),
('Antihistamin',  'Obat alergi'),
('Vitamin',       'Suplemen vitamin'),
('Kortikosteroid','Obat anti inflamasi steroid'),
('Obat Jantung',  'Obat kardiovaskular');

-- -----------------------------------------------------------
-- OBAT
-- -----------------------------------------------------------
INSERT INTO obat (kode, nama, kategori_id, satuan, harga_beli, harga_jual, stok, stok_minimal, pabrikan) VALUES
('OBT-0001', 'Paracetamol 500mg',       1, 'strip',  3500,   5000,   500, 100, 'Sanbe Farma'),
('OBT-0002', 'Amoxicillin 500mg',       2, 'strip',  8000,  12000,   300,  50, 'Kalbe Farma'),
('OBT-0003', 'Amlodipine 10mg',         3, 'strip', 15000,  20000,   200,  50, 'Dexa Medica'),
('OBT-0004', 'Metformin 500mg',         4, 'strip',  5000,   8000,   250,  50, 'Kimia Farma'),
('OBT-0005', 'Ibuprofen 400mg',         1, 'strip',  6000,   9000,   400,  75, 'Sanbe Farma'),
('OBT-0006', 'Omeprazole 20mg',         6, 'strip', 12000,  18000,   300,  50, 'Kalbe Farma'),
('OBT-0007', 'Cetirizine 10mg',         7, 'strip',  4500,   7000,   350,  50, 'Kimia Farma'),
('OBT-0008', 'Vitamin C 500mg',         8, 'strip',  3000,   5000,   500,  50, 'Kimia Farma'),
('OBT-0009', 'Dexametason 0.5mg',       9, 'strip',  8000,  12000,   150,  25, 'Dexa Medica'),
('OBT-0010', 'Captopril 25mg',          3, 'strip',  5000,   7500,   200,  50, 'Sanbe Farma'),
('OBT-0011', 'Cefixime 100mg',          2, 'strip', 25000,  35000,   100,  20, 'Kalbe Farma'),
('OBT-0012', 'Simvastatin 20mg',       10, 'strip', 12000,  18000,   200,  50, 'Dexa Medica'),
('OBT-0013', 'Ranitidine 150mg',        6, 'strip',  7000,  10000,   300,  50, 'Kimia Farma'),
('OBT-0014', 'Diazepam 5mg',            1, 'strip',  9000,  13000,   100,  20, 'Sanbe Farma'),
('OBT-0015', 'Bisolvon 8mg',            1, 'strip',  6000,   9000,   200,  30, 'Boehringer Ingelheim'),
('OBT-0016', 'Salbutamol 2mg',          1, 'strip',  6000,   9000,   180,  30, 'Kalbe Farma'),
('OBT-0017', 'Asam Mefenamat 500mg',    1, 'strip',  8000,  12000,   250,  50, 'Kimia Farma'),
('OBT-0018', 'Furosemide 40mg',         3, 'strip',  7000,  10000,   150,  25, 'Dexa Medica'),
('OBT-0019', 'Allopurinol 300mg',       1, 'strip', 11000,  16000,   150,  30, 'Kalbe Farma'),
('OBT-0020', 'Multivitamin B Complex',  8, 'strip',  5000,   8000,   400,  50, 'Kimia Farma'),
('OBT-0021', 'Lansoprazole 30mg',       6, 'strip', 15000,  22000,   200,  30, 'Kalbe Farma'),
('OBT-0022', 'Glimepiride 2mg',         4, 'strip', 10000,  15000,   150,  30, 'Dexa Medica'),
('OBT-0023', 'Bisoprolol 5mg',         10, 'strip', 14000,  20000,   180,  30, 'Kalbe Farma'),
('OBT-0024', 'CTM 4mg',                 7, 'strip',  2500,   4000,   400,  50, 'Kimia Farma'),
('OBT-0025', 'Piroxicam 20mg',          1, 'strip', 10000,  14000,   200,  30, 'Sanbe Farma');

-- -----------------------------------------------------------
-- RUANGAN
-- -----------------------------------------------------------
INSERT INTO ruangan (kode, nama, tipe, kelas, tarif, keterangan) VALUES
('RNG-VIP',  'Ruang VIP',     'rawat_inap', 'VIP',  500000, 'Rawat inap kelas VIP'),
('RNG-I',    'Ruang Kelas 1', 'rawat_inap', '1',    300000, 'Rawat inap kelas 1'),
('RNG-II',   'Ruang Kelas 2', 'rawat_inap', '2',    200000, 'Rawat inap kelas 2'),
('RNG-III',  'Ruang Kelas 3', 'rawat_inap', '3',    100000, 'Rawat inap kelas 3'),
('RNG-ICU',  'Ruang ICU',     'rawat_inap', 'ICU', 1000000, 'Intensive Care Unit'),
('RNG-UGD',  'UGD',           'ugd',        NULL,   50000,  'Unit Gawat Darurat'),
('RNG-OK',   'Kamar Operasi', 'operasi',    NULL,   0,      'Kamar operasi'),
('RNG-PERI', 'Perinatologi',  'rawat_inap', 'PERI', 350000, 'Perawatan bayi');

INSERT INTO tempat_tidur (ruangan_id, kode) VALUES
(1, 'VIP-01'), (1, 'VIP-02'), (1, 'VIP-03'),
(2, 'I-01'), (2, 'I-02'), (2, 'I-03'), (2, 'I-04'),
(3, 'II-01'), (3, 'II-02'), (3, 'II-03'), (3, 'II-04'), (3, 'II-05'),
(4, 'III-01'), (4, 'III-02'), (4, 'III-03'), (4, 'III-04'), (4, 'III-05'), (4, 'III-06'),
(5, 'ICU-01'), (5, 'ICU-02'),
(6, 'UGD-01'), (6, 'UGD-02'), (6, 'UGD-03'),
(8, 'PERI-01'), (8, 'PERI-02');

-- -----------------------------------------------------------
-- KATEGORI & TINDAKAN
-- -----------------------------------------------------------
INSERT INTO kategori_tindakan (nama, keterangan) VALUES
('Pemeriksaan Umum',   'Tindakan pemeriksaan dasar'),
('Tindakan Medis',     'Tindakan medis lanjutan'),
('Tindakan Bedah',     'Tindakan operasi/bedah'),
('Tindakan Gigi',      'Tindakan dokter gigi'),
('Tindakan Mata',      'Tindakan dokter mata'),
('Konsultasi',         'Konsultasi spesialis');

INSERT INTO tindakan (kode, nama, kategori_id, tarif) VALUES
('TIN-001', 'Pemeriksaan Umum',               1,  50000),
('TIN-002', 'Pemeriksaan Tekanan Darah',      1,  25000),
('TIN-003', 'EKG',                            1,  100000),
('TIN-004', 'Pasang Infus',                   2,  50000),
('TIN-005', 'Jahit Luka',                     2,  100000),
('TIN-006', 'Buang Jangka',                   2,  75000),
('TIN-007', 'Operasi Kecil',                  3,  500000),
('TIN-008', 'Operasi Sedang',                 3, 1500000),
('TIN-009', 'Operasi Besar',                  3, 5000000),
('TIN-010', 'Cabut Gigi',                     4,  100000),
('TIN-011', 'Tambal Gigi',                    4,  150000),
('TIN-012', 'Pemeriksaan Mata',               5,  75000),
('TIN-013', 'Konsultasi Spesialis',           6,  150000),
('TIN-014', 'Konsultasi Gizi',                6,  50000),
('TIN-015', 'Nebulizer',                      2,  40000);

-- -----------------------------------------------------------
-- DIAGNOSA (ICD-10)
-- -----------------------------------------------------------
INSERT INTO diagnosa (kode_icd, nama) VALUES
('I10',     'Hipertensi Esensial'),
('E11',     'Diabetes Melitus Tipe 2'),
('J00',     'Nasofaringitis Akut (Common Cold)'),
('J06',     'Infeksi Saluran Pernapasan Atas Akut'),
('J15',     'Pneumonia Bakteri'),
('K29',     'Gastritis'),
('K30',     'Dispepsia'),
('M54',     'Nyeri Punggung Bawah'),
('N39',     'Infeksi Saluran Kemih'),
('E86',     'Dehidrasi'),
('D50',     'Anemia Defisiensi Besi'),
('A09',     'Diare Gastroenteritis'),
('H10',     'Konjungtivitis'),
('L30',     'Dermatitis'),
('R51',     'Sakit Kepala'),
('M17',     'Osteoartritis Lutut'),
('J45',     'Asma'),
('K02',     'Karies Gigi'),
('H25',     'Katarak'),
('I48',     'Fibrilasi Atrium');

-- -----------------------------------------------------------
-- LABORATORIUM
-- -----------------------------------------------------------
INSERT INTO laboratorium (kode, nama, kategori, tarif, satuan, nilai_normal) VALUES
('LAB-001', 'Darah Rutin',          'Hematologi',    50000, NULL,    NULL),
('LAB-002', 'Hemoglobin (Hb)',      'Hematologi',    15000, 'g/dL',  'L:13-17, P:12-15'),
('LAB-003', 'Leukosit',             'Hematologi',    15000, '/mcL',  '4.500-11.000'),
('LAB-004', 'Trombosit',            'Hematologi',    15000, '/mcL',  '150.000-450.000'),
('LAB-005', 'Gula Darah Sewaktu',   'Kimia Darah',   20000, 'mg/dL', '70-200'),
('LAB-006', 'Gula Darah Puasa',     'Kimia Darah',   20000, 'mg/dL', '70-100'),
('LAB-007', 'Kolesterol Total',     'Kimia Darah',   25000, 'mg/dL', '<200'),
('LAB-008', 'Asam Urat',            'Kimia Darah',   20000, 'mg/dL', 'L:3,4-7,0, P:2,4-6,0'),
('LAB-009', 'Urine Lengkap',        'Urinalisis',    40000, NULL,    NULL),
('LAB-010', 'Tes Kehamilan',        'Urinalisis',    30000, NULL,    NULL),
('LAB-011', 'Feses Lengkap',        'Feses',         35000, NULL,    NULL),
('LAB-012', 'Covid-19 Antigen',     'Imunologi',     100000, NULL,   'Negatif'),
('LAB-013', 'Cek Golongan Darah',   'Imunologi',     30000, NULL,    NULL);

-- -----------------------------------------------------------
-- RADIOLOGI
-- -----------------------------------------------------------
INSERT INTO radiologi (kode, nama, kategori, tarif) VALUES
('RAD-001', 'Foto Thorax',         'Rontgen',  150000),
('RAD-002', 'Foto Abdomen',        'Rontgen',  150000),
('RAD-003', 'Foto Ekstremitas',    'Rontgen',  120000),
('RAD-004', 'USG Abdomen',         'USG',      250000),
('RAD-005', 'USG Kandungan',       'USG',      250000),
('RAD-006', 'CT Scan Kepala',      'CT Scan',  500000),
('RAD-007', 'CT Scan Abdomen',     'CT Scan',  750000),
('RAD-008', 'MRI Otak',            'MRI',      2000000),
('RAD-009', 'Mammografi',          'Rontgen',  350000),
('RAD-010', 'Echocardiography',    'USG',      400000);

COMMIT;
