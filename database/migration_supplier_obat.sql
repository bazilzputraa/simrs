-- Hubungkan obat ke supplier, isi dari pabrikan yang sudah ada
-- ============================================================

ALTER TABLE obat ADD COLUMN IF NOT EXISTS supplier_id INTEGER REFERENCES supplier(id);

INSERT INTO supplier (nama)
SELECT DISTINCT pabrikan FROM obat
WHERE pabrikan IS NOT NULL AND pabrikan != ''
AND pabrikan NOT IN (SELECT nama FROM supplier);

UPDATE obat SET supplier_id = s.id
FROM supplier s
WHERE s.nama = obat.pabrikan AND obat.supplier_id IS NULL;
