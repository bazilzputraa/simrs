-- Penerimaan Obat — Stock In
-- Run after all other migrations
-- ============================================================

CREATE TABLE IF NOT EXISTS supplier (
	id         INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	nama       VARCHAR(200) NOT NULL,
	alamat     TEXT,
	no_telp    VARCHAR(20),
	email      VARCHAR(100),
	npwp       VARCHAR(30),
	status     BOOLEAN DEFAULT TRUE,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS penerimaan_obat (
	id             INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	kode           VARCHAR(20)  NOT NULL UNIQUE,
	tgl_terima     DATE         NOT NULL DEFAULT CURRENT_DATE,
	supplier_id    INTEGER      REFERENCES supplier(id),
	user_id        INTEGER      REFERENCES users(id),
	catatan        TEXT,
	created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS detail_penerimaan_obat (
	id               INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
	penerimaan_id    INTEGER   NOT NULL REFERENCES penerimaan_obat(id) ON DELETE CASCADE,
	obat_id          INTEGER   NOT NULL REFERENCES obat(id),
	qty              NUMERIC(15,2) NOT NULL CHECK (qty > 0),
	harga_beli       NUMERIC(15,2) DEFAULT 0
);

CREATE INDEX IF NOT EXISTS idx_penerimaan_obat_tgl ON penerimaan_obat(tgl_terima);
CREATE INDEX IF NOT EXISTS idx_penerimaan_obat_supplier ON penerimaan_obat(supplier_id);
CREATE INDEX IF NOT EXISTS idx_detail_penerimaan_obat_penerimaan ON detail_penerimaan_obat(penerimaan_id);
