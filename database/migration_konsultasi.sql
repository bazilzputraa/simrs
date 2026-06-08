-- e-Konsultasi
-- ============================================================

CREATE TABLE IF NOT EXISTS konsultasi (
	id         INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	pasien_id  INTEGER   NOT NULL REFERENCES pasien(id) ON DELETE CASCADE,
	dokter_id  INTEGER   NOT NULL REFERENCES dokter(id) ON DELETE CASCADE,
	pesan      TEXT      NOT NULL,
	balasan    TEXT,
	tgl_kirim  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	tgl_balas  TIMESTAMP,
	status     VARCHAR(20) DEFAULT 'menunggu',  -- menunggu, dibalas
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_konsultasi_pasien ON konsultasi(pasien_id);
CREATE INDEX IF NOT EXISTS idx_konsultasi_dokter ON konsultasi(dokter_id);

-- Permission
INSERT INTO permissions (kode, nama, grup)
SELECT 'konsultasi', 'e-Konsultasi', 'pelayanan'
WHERE NOT EXISTS (SELECT 1 FROM permissions WHERE kode = 'konsultasi');

INSERT INTO role_permissions (role_id, permission_kode)
SELECT r.id, 'konsultasi'
FROM roles r
WHERE r.kode IN ('admin', 'dokter')
AND NOT EXISTS (
	SELECT 1 FROM role_permissions rp WHERE rp.role_id = r.id AND rp.permission_kode = 'konsultasi'
);
