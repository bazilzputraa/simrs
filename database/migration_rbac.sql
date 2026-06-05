-- RBAC — Role-Based Access Control
-- Run after schema.sql and seed.sql
-- Safe to re-run (idempotent, no explicit transaction)
-- ============================================================

CREATE TABLE IF NOT EXISTS permissions (
	id         INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	kode       VARCHAR(50)  NOT NULL UNIQUE,
	nama       VARCHAR(100) NOT NULL,
	grup       VARCHAR(50)  NOT NULL DEFAULT 'lainnya',
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS role_permissions (
	id              INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	role_id         INTEGER   NOT NULL REFERENCES roles(id) ON DELETE CASCADE,
	permission_kode VARCHAR(50) NOT NULL REFERENCES permissions(kode) ON DELETE CASCADE,
	created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	UNIQUE (role_id, permission_kode)
);

INSERT INTO permissions (kode, nama, grup) VALUES
('pasien',      'Manajemen Pasien',      'master'),
('dokter',      'Manajemen Dokter',      'master'),
('poli',        'Manajemen Poli',        'master'),
('obat',        'Manajemen Obat',        'master'),
('tindakan',    'Manajemen Tindakan',    'master'),
('ruangan',     'Manajemen Ruangan',     'master'),
('antrean',     'Manajemen Antrean',     'pelayanan'),
('pendaftaran', 'Pendaftaran Pasien',    'pelayanan'),
('rekam_medis', 'Rekam Medis',           'pelayanan'),
('resep',       'Resep Obat',            'pelayanan'),
('pembayaran',  'Pembayaran',            'pelayanan'),
('laporan',     'Laporan & Statistik',   'laporan'),
('user',        'Manajemen Pengguna',    'sistem'),
('hak_akses',   'Hak Akses (RBAC)',      'sistem')
ON CONFLICT (kode) DO NOTHING;

DELETE FROM role_permissions;

INSERT INTO role_permissions (role_id, permission_kode)
SELECT r.id, p.kode FROM roles r, permissions p WHERE r.kode = 'admin';

INSERT INTO role_permissions (role_id, permission_kode)
SELECT r.id, p.kode FROM roles r, permissions p
WHERE r.kode = 'dokter'
AND p.kode IN ('pasien','obat','tindakan','pendaftaran','rekam_medis','resep','antrean');

INSERT INTO role_permissions (role_id, permission_kode)
SELECT r.id, p.kode FROM roles r, permissions p
WHERE r.kode = 'perawat'
AND p.kode IN ('pasien','pendaftaran','rekam_medis','antrean');

INSERT INTO role_permissions (role_id, permission_kode)
SELECT r.id, p.kode FROM roles r, permissions p
WHERE r.kode = 'farmasi'
AND p.kode IN ('obat','resep');

INSERT INTO role_permissions (role_id, permission_kode)
SELECT r.id, p.kode FROM roles r, permissions p
WHERE r.kode = 'pendaftaran'
AND p.kode IN ('pasien','dokter','poli','pendaftaran','antrean');

INSERT INTO role_permissions (role_id, permission_kode)
SELECT r.id, p.kode FROM roles r, permissions p
WHERE r.kode = 'kasir'
AND p.kode IN ('pasien','pembayaran','laporan');

INSERT INTO role_permissions (role_id, permission_kode)
SELECT r.id, p.kode FROM roles r, permissions p
WHERE r.kode = 'laborat'
AND p.kode IN ('pasien','rekam_medis');

INSERT INTO role_permissions (role_id, permission_kode)
SELECT r.id, p.kode FROM roles r, permissions p
WHERE r.kode = 'radiologi'
AND p.kode IN ('pasien','rekam_medis');

INSERT INTO role_permissions (role_id, permission_kode)
SELECT r.id, p.kode FROM roles r, permissions p
WHERE r.kode = 'manajemen'
AND p.kode IN ('pasien','dokter','poli','obat','tindakan','ruangan','laporan');

CREATE INDEX IF NOT EXISTS idx_role_permissions_role ON role_permissions(role_id);
CREATE INDEX IF NOT EXISTS idx_role_permissions_perm ON role_permissions(permission_kode);
