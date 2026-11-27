/**
 * Trigger utama untuk tabel nota.
 *
 * Fungsi:
 * - menghitung subtotal dari total jumlah item pada nota_isi
 * - menghitung total = subtotal - diskon_nominal
 * - menghitung bayar dari total jumlah pembayaran pada nota_bayar
 * - menghitung sisa = total - bayar
 * - menentukan status_nota otomatis berdasarkan nominal bayar
 *
 * Catatan penting:
 * - diskon_nominal tetap manual input, bukan trigger
 * - status_nota hanya otomatis untuk 0, 1, 2
 * - status 3 (Nota Batal) dipertahankan sebagai status manual
 *
 * Disesuaikan dengan migrasi CreateNota (2026-09-30-000004):
 * - kolom nettotal sudah TIDAK ADA, diganti kolom `total`
 * - sisa = total - bayar (bukan nettotal - bayar)
 *
 * Rantai pemicu (tanpa referensi silang yang berputar):
 * - insert item (trg_nota_isi) / bayar (trg_nota_bayar) -> menyentuh nota
 * - setiap UPDATE pada nota memicu trigger BEFORE UPDATE ini -> hitung ulang
 */

DELIMITER $$

DROP TRIGGER IF EXISTS trg_nota_before_insert$$
CREATE TRIGGER trg_nota_before_insert
BEFORE INSERT ON nota
FOR EACH ROW
BEGIN
    SET NEW.subtotal = 0;
    SET NEW.bayar = 0;
    SET NEW.total = NEW.subtotal - NEW.diskon_nominal;
    SET NEW.sisa = NEW.total - NEW.bayar;
    SET NEW.status_nota = 0;
END$$

DROP TRIGGER IF EXISTS trg_nota_before_update$$
CREATE TRIGGER trg_nota_before_update
BEFORE UPDATE ON nota
FOR EACH ROW
BEGIN
    SET NEW.subtotal = (
        SELECT COALESCE(SUM(jumlah), 0)
        FROM nota_isi
        WHERE nota_id = OLD.id
    );

    SET NEW.bayar = (
        SELECT COALESCE(SUM(uang_bayar), 0)
        FROM nota_bayar
        WHERE nota_id = OLD.id
    );

    SET NEW.total = NEW.subtotal - NEW.diskon_nominal;
    SET NEW.sisa = NEW.total - NEW.bayar;
    SET NEW.status_nota = CASE
        WHEN NEW.status_nota = 3 OR OLD.status_nota = 3 THEN 3
        WHEN NEW.bayar = 0 THEN 0
        WHEN NEW.bayar >= NEW.total THEN 2
        ELSE 1
    END;
END$$

DELIMITER ;