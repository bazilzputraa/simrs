-- Setting Sistem
-- ============================================================

CREATE TABLE IF NOT EXISTS setting (
	id     INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	key    VARCHAR(50) NOT NULL UNIQUE,
	value  TEXT NOT NULL
);

-- Default values
INSERT INTO setting (key, value) VALUES
	('nama_rs', 'Rumah Sakit Umum Daerah'),
	('alamat_rs', 'Jl. Kesehatan No. 1'),
	('kota_rs', 'Kota'),
	('telp_rs', '(021) 1234567'),
	('email_rs', 'info@rsud.example.com'),
	('website_rs', 'https://rsud.example.com'),
	('logo', '')
ON CONFLICT (key) DO NOTHING;

-- Permission
INSERT INTO permissions (kode, nama, grup)
SELECT 'setting', 'Setting', 'sistem'
WHERE NOT EXISTS (SELECT 1 FROM permissions WHERE kode = 'setting');

INSERT INTO role_permissions (role_id, permission_kode)
SELECT r.id, 'setting'
FROM roles r
WHERE r.kode = 'admin'
AND NOT EXISTS (
	SELECT 1 FROM role_permissions rp WHERE rp.role_id = r.id AND rp.permission_kode = 'setting'
);
