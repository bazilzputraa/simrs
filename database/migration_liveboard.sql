-- Liveboard / Queue Management migration
-- Run: \i database/migration_liveboard.sql

ALTER TABLE pendaftaran ADD COLUMN IF NOT EXISTS no_antrean VARCHAR(10);
ALTER TABLE pendaftaran ADD COLUMN IF NOT EXISTS panggilan_ke INTEGER DEFAULT 0;
ALTER TABLE pendaftaran ADD COLUMN IF NOT EXISTS panggilan_terakhir TIMESTAMP;

ALTER TABLE pendaftaran DROP CONSTRAINT IF EXISTS pendaftaran_status_check;
ALTER TABLE pendaftaran ADD CONSTRAINT pendaftaran_status_check
    CHECK (status IN ('menunggu','dipanggil','diperiksa','selesai','batal'));

CREATE INDEX IF NOT EXISTS idx_pendaftaran_antrean ON pendaftaran(tgl_daftar, poli_id, no_antrean);
