-- Patient reply to e-Konsultasi
-- Adds columns for patient's follow-up reply
-- ============================================================

ALTER TABLE konsultasi
	ADD COLUMN IF NOT EXISTS balasan_pasien    TEXT,
	ADD COLUMN IF NOT EXISTS tgl_balas_pasien  TIMESTAMP;
