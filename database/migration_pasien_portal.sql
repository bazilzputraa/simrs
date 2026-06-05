-- Portal Pasien — add patient auth columns
-- Run after schema.sql + seed.sql
-- Safe to re-run (idempotent)

ALTER TABLE pasien ADD COLUMN IF NOT EXISTS password VARCHAR(255);
ALTER TABLE pasien ADD COLUMN IF NOT EXISTS last_login TIMESTAMP;
