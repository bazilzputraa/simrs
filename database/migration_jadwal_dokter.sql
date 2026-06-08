-- Jadwal Dokter
-- ============================================================

CREATE TABLE IF NOT EXISTS dokter_jadwal (
	id         INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	dokter_id  INTEGER      NOT NULL REFERENCES dokter(id) ON DELETE CASCADE,
	hari       VARCHAR(10)  NOT NULL CHECK (hari IN ('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')),
	jam_mulai  TIME         NOT NULL,
	jam_selesai TIME        NOT NULL,
	poli_id    INTEGER      REFERENCES poli(id),
	kuota      INTEGER      DEFAULT 0,
	status     BOOLEAN      DEFAULT TRUE,
	created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
	UNIQUE (dokter_id, hari, jam_mulai)
);

-- Permission for jadwal_dokter (kode: 'jadwal_dokter', grup: 'master')
INSERT INTO permissions (kode, nama, grup)
SELECT 'jadwal_dokter', 'Jadwal Dokter', 'master'
WHERE NOT EXISTS (SELECT 1 FROM permissions WHERE kode = 'jadwal_dokter');

-- Assign to admin, pendaftaran
INSERT INTO role_permissions (role_id, permission_kode)
SELECT r.id, 'jadwal_dokter'
FROM roles r
WHERE r.kode IN ('admin', 'pendaftaran')
AND NOT EXISTS (
	SELECT 1 FROM role_permissions rp
	WHERE rp.role_id = r.id AND rp.permission_kode = 'jadwal_dokter'
);
