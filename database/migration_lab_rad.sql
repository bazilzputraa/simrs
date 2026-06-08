-- Permissions for Laborat & Radiologi
-- ============================================================

INSERT INTO permissions (kode, nama, grup)
SELECT 'laborat', 'Laboratorium', 'pelayanan'
WHERE NOT EXISTS (SELECT 1 FROM permissions WHERE kode = 'laborat');

INSERT INTO permissions (kode, nama, grup)
SELECT 'radiologi', 'Radiologi', 'pelayanan'
WHERE NOT EXISTS (SELECT 1 FROM permissions WHERE kode = 'radiologi');

INSERT INTO role_permissions (role_id, permission_kode)
SELECT r.id, 'laborat'
FROM roles r
WHERE r.kode IN ('admin', 'dokter', 'laborat')
AND NOT EXISTS (
	SELECT 1 FROM role_permissions rp WHERE rp.role_id = r.id AND rp.permission_kode = 'laborat'
);

INSERT INTO role_permissions (role_id, permission_kode)
SELECT r.id, 'radiologi'
FROM roles r
WHERE r.kode IN ('admin', 'dokter', 'radiologi')
AND NOT EXISTS (
	SELECT 1 FROM role_permissions rp WHERE rp.role_id = r.id AND rp.permission_kode = 'radiologi'
);
