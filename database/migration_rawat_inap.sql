-- Rawat Inap + Catatan Perawat
-- ============================================================

CREATE TABLE IF NOT EXISTS catatan_perawat (
	id             INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	rawat_inap_id  INTEGER      NOT NULL REFERENCES rawat_inap(id) ON DELETE CASCADE,
	petugas_id     INTEGER      REFERENCES users(id),
	catatan        TEXT         NOT NULL,
	tindakan       VARCHAR(200),
	created_at     TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);

-- Permission
INSERT INTO permissions (kode, nama, grup)
SELECT 'rawat_inap', 'Rawat Inap', 'pelayanan'
WHERE NOT EXISTS (SELECT 1 FROM permissions WHERE kode = 'rawat_inap');

INSERT INTO role_permissions (role_id, permission_kode)
SELECT r.id, 'rawat_inap'
FROM roles r
WHERE r.kode IN ('admin', 'dokter', 'perawat')
AND NOT EXISTS (
	SELECT 1 FROM role_permissions rp
	WHERE rp.role_id = r.id AND rp.permission_kode = 'rawat_inap'
);
