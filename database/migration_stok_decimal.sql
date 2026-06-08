-- Ubah stok/jumlah/qty ke NUMERIC(15,2) untuk dukungan desimal
-- ============================================================

ALTER TABLE obat ALTER COLUMN stok TYPE NUMERIC(15,2);
ALTER TABLE obat ALTER COLUMN stok_minimal TYPE NUMERIC(15,2);

ALTER TABLE detail_resep ALTER COLUMN jumlah TYPE NUMERIC(15,2);

ALTER TABLE detail_penerimaan_obat ALTER COLUMN qty TYPE NUMERIC(15,2);
