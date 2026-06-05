-- SIMRS — Sistem Informasi Manajemen Rumah Sakit
-- PostgreSQL 15+ Schema
-- ============================================================

BEGIN;

-- -----------------------------------------------------------
-- 1. MASTER DATA — Sumber Daya & Referensi
-- -----------------------------------------------------------

CREATE TABLE roles (
	id         INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	kode       VARCHAR(20)  NOT NULL UNIQUE,
	nama       VARCHAR(100) NOT NULL,
	deskripsi  TEXT,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE users (
	id           INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	username     VARCHAR(50)  NOT NULL UNIQUE,
	password     VARCHAR(255) NOT NULL,
	email        VARCHAR(100),
	role_id      INTEGER      NOT NULL REFERENCES roles(id),
	is_active    BOOLEAN DEFAULT TRUE,
	last_login   TIMESTAMP,
	created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	updated_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE user_profiles (
	id            INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	user_id       INTEGER   NOT NULL UNIQUE REFERENCES users(id) ON DELETE CASCADE,
	nama_lengkap  VARCHAR(150) NOT NULL,
	nik           VARCHAR(20),
	tempat_lahir  VARCHAR(100),
	tanggal_lahir DATE,
	jenis_kelamin VARCHAR(1) CHECK (jenis_kelamin IN ('L','P')),
	alamat        TEXT,
	no_telp       VARCHAR(20),
	photo         VARCHAR(255),
	created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE poli (
	id          INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	kode        VARCHAR(10)  NOT NULL UNIQUE,
	nama        VARCHAR(100) NOT NULL,
	lokasi      VARCHAR(100),
	keterangan  TEXT,
	status      BOOLEAN DEFAULT TRUE,
	created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE dokter (
	id            INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	kode          VARCHAR(10)  NOT NULL UNIQUE,
	user_id       INTEGER REFERENCES users(id),
	poli_id       INTEGER REFERENCES poli(id),
	nama          VARCHAR(150) NOT NULL,
	sip           VARCHAR(50),
	spesialisasi  VARCHAR(100),
	tarif         NUMERIC(15,2) DEFAULT 0,
	status        BOOLEAN DEFAULT TRUE,
	created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE perawat (
	id         INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	kode       VARCHAR(10)  NOT NULL UNIQUE,
	user_id    INTEGER REFERENCES users(id),
	nama       VARCHAR(150) NOT NULL,
	nik        VARCHAR(20),
	spesialisasi VARCHAR(100),
	status     BOOLEAN DEFAULT TRUE,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE pasien (
	id                INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	no_rm             VARCHAR(20)  NOT NULL UNIQUE,
	nik               VARCHAR(20)  UNIQUE,
	nama              VARCHAR(150) NOT NULL,
	tempat_lahir      VARCHAR(100),
	tanggal_lahir     DATE,
	jenis_kelamin     VARCHAR(1) CHECK (jenis_kelamin IN ('L','P')),
	golongan_darah    VARCHAR(2),
	alamat            TEXT,
	no_telp           VARCHAR(20),
	email             VARCHAR(100),
	pekerjaan         VARCHAR(100),
	status_pernikahan VARCHAR(20),
	nama_ibu          VARCHAR(150),
	asuransi          VARCHAR(100),
	no_asuransi       VARCHAR(50),
	created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	updated_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE kategori_obat (
	id          INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	nama        VARCHAR(100) NOT NULL,
	keterangan  TEXT
);

CREATE TABLE obat (
	id            INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	kode          VARCHAR(20)  NOT NULL UNIQUE,
	nama          VARCHAR(200) NOT NULL,
	kategori_id   INTEGER REFERENCES kategori_obat(id),
	satuan        VARCHAR(20)  NOT NULL,
	harga_beli    NUMERIC(15,2) DEFAULT 0,
	harga_jual    NUMERIC(15,2) DEFAULT 0,
	stok          INTEGER      DEFAULT 0,
	stok_minimal  INTEGER      DEFAULT 0,
	expired_date  DATE,
	pabrikan      VARCHAR(100),
	status        BOOLEAN DEFAULT TRUE,
	created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE ruangan (
	id          INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	kode        VARCHAR(10)  NOT NULL UNIQUE,
	nama        VARCHAR(100) NOT NULL,
	tipe        VARCHAR(20)  NOT NULL CHECK (tipe IN ('rawat_inap','ugd','klinik','operasi')),
	kelas       VARCHAR(10),
	tarif       NUMERIC(15,2) DEFAULT 0,
	keterangan  TEXT,
	status      BOOLEAN DEFAULT TRUE,
	created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tempat_tidur (
	id           INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	ruangan_id   INTEGER     NOT NULL REFERENCES ruangan(id),
	kode         VARCHAR(10) NOT NULL,
	status       VARCHAR(20) DEFAULT 'tersedia' CHECK (status IN ('tersedia','terisi','perbaikan')),
	created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	UNIQUE (ruangan_id, kode)
);

CREATE TABLE kategori_tindakan (
	id          INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	nama        VARCHAR(100) NOT NULL,
	keterangan  TEXT
);

CREATE TABLE tindakan (
	id           INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	kode         VARCHAR(20)  NOT NULL UNIQUE,
	nama         VARCHAR(200) NOT NULL,
	kategori_id  INTEGER REFERENCES kategori_tindakan(id),
	tarif        NUMERIC(15,2) DEFAULT 0,
	keterangan   TEXT,
	status       BOOLEAN DEFAULT TRUE,
	created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -----------------------------------------------------------
-- 2. REFERENSI MEDIS
-- -----------------------------------------------------------

CREATE TABLE diagnosa (
	id        INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	kode_icd  VARCHAR(10)  NOT NULL UNIQUE,
	nama      VARCHAR(200) NOT NULL,
	keterangan TEXT
);

-- -----------------------------------------------------------
-- 3. TRANSAKSI — Pelayanan Medis
-- -----------------------------------------------------------

CREATE TABLE pendaftaran (
	id                INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	no_registrasi     VARCHAR(20) NOT NULL UNIQUE,
	pasien_id         INTEGER     NOT NULL REFERENCES pasien(id),
	poli_id           INTEGER     REFERENCES poli(id),
	dokter_id         INTEGER     REFERENCES dokter(id),
	tgl_daftar        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	keluhan           TEXT,
	status            VARCHAR(20) DEFAULT 'menunggu' CHECK (status IN ('menunggu','dipanggil','diperiksa','selesai','batal')),
	cara_masuk        VARCHAR(20) DEFAULT 'rawat_jalan' CHECK (cara_masuk IN ('rawat_jalan','ugd','rujukan')),
	cara_bayar        VARCHAR(20) DEFAULT 'tunai' CHECK (cara_bayar IN ('tunai','bpjs','asuransi','umum')),
	no_antrean        VARCHAR(10),
	panggilan_ke      INTEGER DEFAULT 0,
	panggilan_terakhir TIMESTAMP,
	created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE rekam_medis (
	id                 INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	pendaftaran_id     INTEGER NOT NULL REFERENCES pendaftaran(id),
	pasien_id          INTEGER NOT NULL REFERENCES pasien(id),
	dokter_id          INTEGER NOT NULL REFERENCES dokter(id),
	tgl_periksa        DATE DEFAULT CURRENT_DATE,
	anamnesa           TEXT,
	diagnosa_utama_id  INTEGER REFERENCES diagnosa(id),
	diagnosa_sekunder  TEXT,
	terapi             TEXT,
	catatan            TEXT,
	created_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	updated_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE rekam_medis_tindakan (
	id               INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	rekam_medis_id   INTEGER NOT NULL REFERENCES rekam_medis(id),
	tindakan_id      INTEGER NOT NULL REFERENCES tindakan(id),
	jumlah           INTEGER DEFAULT 1,
	dokter_id        INTEGER REFERENCES dokter(id),
	catatan          TEXT
);

CREATE TABLE resep (
	id             INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	kode           VARCHAR(20) NOT NULL UNIQUE,
	rekam_medis_id INTEGER     NOT NULL REFERENCES rekam_medis(id),
	dokter_id      INTEGER     NOT NULL REFERENCES dokter(id),
	tgl_resep      DATE DEFAULT CURRENT_DATE,
	status         VARCHAR(20) DEFAULT 'menunggu' CHECK (status IN ('menunggu','ditebus','selesai','batal')),
	total_harga    NUMERIC(15,2) DEFAULT 0,
	catatan        TEXT,
	created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE detail_resep (
	id           INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	resep_id     INTEGER   NOT NULL REFERENCES resep(id) ON DELETE CASCADE,
	obat_id      INTEGER   NOT NULL REFERENCES obat(id),
	jumlah       INTEGER   NOT NULL CHECK (jumlah > 0),
	aturan_pakai VARCHAR(200),
	catatan      TEXT
);

-- -----------------------------------------------------------
-- 4. TRANSAKSI — Penunjang Medis
-- -----------------------------------------------------------

CREATE TABLE laboratorium (
	id           INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	kode         VARCHAR(10)  NOT NULL UNIQUE,
	nama         VARCHAR(200) NOT NULL,
	kategori     VARCHAR(50),
	tarif        NUMERIC(15,2) DEFAULT 0,
	satuan       VARCHAR(20),
	nilai_normal VARCHAR(100),
	status       BOOLEAN DEFAULT TRUE
);

CREATE TABLE hasil_laboratorium (
	id              INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	rekam_medis_id  INTEGER NOT NULL REFERENCES rekam_medis(id),
	laboratorium_id INTEGER NOT NULL REFERENCES laboratorium(id),
	hasil           VARCHAR(100),
	status          VARCHAR(20) DEFAULT 'menunggu' CHECK (status IN ('menunggu','selesai','ditolak')),
	tgl_periksa     TIMESTAMP,
	petugas_id      INTEGER REFERENCES users(id),
	catatan         TEXT,
	created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE radiologi (
	id         INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	kode       VARCHAR(10)  NOT NULL UNIQUE,
	nama       VARCHAR(200) NOT NULL,
	kategori   VARCHAR(50),
	tarif      NUMERIC(15,2) DEFAULT 0,
	status     BOOLEAN DEFAULT TRUE
);

CREATE TABLE hasil_radiologi (
	id              INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	rekam_medis_id  INTEGER NOT NULL REFERENCES rekam_medis(id),
	radiologi_id    INTEGER NOT NULL REFERENCES radiologi(id),
	hasil           TEXT,
	kesimpulan      TEXT,
	status          VARCHAR(20) DEFAULT 'menunggu' CHECK (status IN ('menunggu','selesai','ditolak')),
	tgl_periksa     TIMESTAMP,
	petugas_id      INTEGER REFERENCES users(id),
	created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -----------------------------------------------------------
-- 5. TRANSAKSI — Rawat Inap
-- -----------------------------------------------------------

CREATE TABLE rawat_inap (
	id               INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	pendaftaran_id   INTEGER NOT NULL REFERENCES pendaftaran(id),
	pasien_id        INTEGER NOT NULL REFERENCES pasien(id),
	ruangan_id       INTEGER NOT NULL REFERENCES ruangan(id),
	tempat_tidur_id  INTEGER NOT NULL REFERENCES tempat_tidur(id),
	tgl_masuk        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	tgl_keluar       TIMESTAMP,
	diagnosa_masuk   TEXT,
	diagnosa_keluar  TEXT,
	status           VARCHAR(20) DEFAULT 'rawat' CHECK (status IN ('rawat','keluar','pindah')),
	created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	updated_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -----------------------------------------------------------
-- 6. KEUANGAN
-- -----------------------------------------------------------

CREATE TABLE pembayaran (
	id             INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	no_invoice     VARCHAR(20) NOT NULL UNIQUE,
	pasien_id      INTEGER     NOT NULL REFERENCES pasien(id),
	pendaftaran_id INTEGER     REFERENCES pendaftaran(id),
	tgl_bayar      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	total          NUMERIC(15,2) DEFAULT 0,
	diskon         NUMERIC(15,2) DEFAULT 0,
	grand_total    NUMERIC(15,2) DEFAULT 0,
	status         VARCHAR(20) DEFAULT 'pending' CHECK (status IN ('pending','lunas','batal')),
	metode_bayar   VARCHAR(20) DEFAULT 'tunai',
	catatan        TEXT,
	user_id        INTEGER REFERENCES users(id),
	created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE detail_pembayaran (
	id             INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	pembayaran_id  INTEGER     NOT NULL REFERENCES pembayaran(id) ON DELETE CASCADE,
	kategori       VARCHAR(50) NOT NULL,
	ref_id         INTEGER,
	keterangan     TEXT,
	jumlah         NUMERIC(15,2) DEFAULT 0,
	subtotal       NUMERIC(15,2) DEFAULT 0
);

-- -----------------------------------------------------------
-- 7. LOG
-- -----------------------------------------------------------

CREATE TABLE log_aktivitas (
	id         INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	user_id    INTEGER REFERENCES users(id),
	aktivitas  VARCHAR(100) NOT NULL,
	keterangan TEXT,
	ip_address VARCHAR(50),
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -----------------------------------------------------------
-- INDEXES
-- -----------------------------------------------------------
CREATE INDEX idx_users_role         ON users(role_id);
CREATE INDEX idx_dokter_poli        ON dokter(poli_id);
CREATE INDEX idx_pasien_no_rm       ON pasien(no_rm);
CREATE INDEX idx_pasien_nik         ON pasien(nik);
CREATE INDEX idx_obat_kategori      ON obat(kategori_id);
CREATE INDEX idx_tempat_tidur_ruang ON tempat_tidur(ruangan_id);
CREATE INDEX idx_tindakan_kategori  ON tindakan(kategori_id);

CREATE INDEX idx_pendaftaran_pasien  ON pendaftaran(pasien_id);
CREATE INDEX idx_pendaftaran_tgl     ON pendaftaran(tgl_daftar);
CREATE INDEX idx_pendaftaran_status  ON pendaftaran(status);
CREATE INDEX idx_rekam_medis_daftar  ON rekam_medis(pendaftaran_id);
CREATE INDEX idx_rekam_medis_pasien  ON rekam_medis(pasien_id);
CREATE INDEX idx_resep_rm            ON resep(rekam_medis_id);
CREATE INDEX idx_resep_status        ON resep(status);
CREATE INDEX idx_hasil_lab_rm        ON hasil_laboratorium(rekam_medis_id);
CREATE INDEX idx_hasil_rad_rm        ON hasil_radiologi(rekam_medis_id);
CREATE INDEX idx_rawat_inap_pasien   ON rawat_inap(pasien_id);
CREATE INDEX idx_pembayaran_pasien   ON pembayaran(pasien_id);
CREATE INDEX idx_pembayaran_status   ON pembayaran(status);

COMMIT;
