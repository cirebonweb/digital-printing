/**
 * Trigger untuk tabel laporan (header laporan harian / penutupan kas).
 *
 * Acuan K-27: "Header laporan harian dihitung otomatis dengan trigger MySQL
 * dari baris laporan (misalnya jumlah pemasukan/pengeluaran/tunai/transfer)
 * agar tidak ada selisih antara header dan baris."
 *
 * Rumus (disesuaikan dengan migrasi CreateLaporan 2026-09-30-000006):
 * - pemasukan   = SUM(laporan_isi.pemasukan)      per laporan_id
 * - pengeluaran = SUM(laporan_isi.pengeluaran)    per laporan_id
 * - pendapatan  = pemasukan - pengeluaran         (komentar kolom migrasi)
 * - tunai       = SUM(nota_bayar.uang_bayar) WHERE tgl_bayar = tanggal
 *                 AND metode_bayar = 0
 * - transfer    = SUM(nota_bayar.uang_bayar) WHERE tgl_bayar = tanggal
 *                 AND metode_bayar IN (1, 2)  -- "total bayar transfer/QRIS
 *                 hari itu" (komentar kolom migrasi CreateLaporan)
 *
 * Rantai pemicu:
 * - laporan BEFORE INSERT/UPDATE -> menghitung ulang kelima kolom di atas
 *   (nilai yang dikirim aplikasi selalu ditimpa, sesuai K-27)
 * - laporan_isi AFTER INSERT/UPDATE/DELETE -> menyentuh updated_at laporan
 *   terkait sehingga header dihitung ulang
 * - nota_bayar AFTER INSERT/UPDATE/DELETE (trg_nota_bayar.sql) -> menyentuh
 *   laporan pada tanggal pembayaran agar tunai/transfer ikut terbarui walau
 *   pembayaran ditambah/diedit setelah laporan ditutup
 *
 * Urutan penerapan: trg_nota.sql, trg_nota_isi.sql, trg_nota_bayar.sql,
 * trg_laporan.sql, trg_bahan_order_isi.sql (semua idempoten / aman diulang).
 */

DELIMITER $$

DROP TRIGGER IF EXISTS trg_laporan_before_insert$$
CREATE TRIGGER trg_laporan_before_insert
BEFORE INSERT ON laporan
FOR EACH ROW
BEGIN
    -- Baris laporan_isi belum ada saat header dibuat (FK laporan_id),
    -- jadi pemasukan/pengeluaran diisi 0 dan dihitung ulang oleh
    -- trg_laporan_isi_after_* begitu baris isian masuk.
    SET NEW.pemasukan = 0;
    SET NEW.pengeluaran = 0;
    SET NEW.pendapatan = 0;
    SET NEW.tunai = (
        SELECT COALESCE(SUM(uang_bayar), 0)
        FROM nota_bayar
        WHERE tgl_bayar = NEW.tanggal AND metode_bayar = 0
    );
    SET NEW.transfer = (
        SELECT COALESCE(SUM(uang_bayar), 0)
        FROM nota_bayar
        WHERE tgl_bayar = NEW.tanggal AND metode_bayar IN (1, 2)
    );
END$$

DROP TRIGGER IF EXISTS trg_laporan_before_update$$
CREATE TRIGGER trg_laporan_before_update
BEFORE UPDATE ON laporan
FOR EACH ROW
BEGIN
    SET NEW.pemasukan = (
        SELECT COALESCE(SUM(pemasukan), 0)
        FROM laporan_isi
        WHERE laporan_id = OLD.id
    );

    SET NEW.pengeluaran = (
        SELECT COALESCE(SUM(pengeluaran), 0)
        FROM laporan_isi
        WHERE laporan_id = OLD.id
    );

    SET NEW.pendapatan = NEW.pemasukan - NEW.pengeluaran;

    SET NEW.tunai = (
        SELECT COALESCE(SUM(uang_bayar), 0)
        FROM nota_bayar
        WHERE tgl_bayar = NEW.tanggal AND metode_bayar = 0
    );

    SET NEW.transfer = (
        SELECT COALESCE(SUM(uang_bayar), 0)
        FROM nota_bayar
        WHERE tgl_bayar = NEW.tanggal AND metode_bayar IN (1, 2)
    );
END$$

DROP TRIGGER IF EXISTS trg_laporan_isi_after_insert$$
CREATE TRIGGER trg_laporan_isi_after_insert
AFTER INSERT ON laporan_isi
FOR EACH ROW
BEGIN
    UPDATE laporan
    SET updated_at = CURRENT_TIMESTAMP
    WHERE id = NEW.laporan_id;
END$$

DROP TRIGGER IF EXISTS trg_laporan_isi_after_update$$
CREATE TRIGGER trg_laporan_isi_after_update
AFTER UPDATE ON laporan_isi
FOR EACH ROW
BEGIN
    UPDATE laporan
    SET updated_at = CURRENT_TIMESTAMP
    WHERE id = OLD.laporan_id;

    IF NEW.laporan_id <> OLD.laporan_id THEN
        UPDATE laporan
        SET updated_at = CURRENT_TIMESTAMP
        WHERE id = NEW.laporan_id;
    END IF;
END$$

DROP TRIGGER IF EXISTS trg_laporan_isi_after_delete$$
CREATE TRIGGER trg_laporan_isi_after_delete
AFTER DELETE ON laporan_isi
FOR EACH ROW
BEGIN
    UPDATE laporan
    SET updated_at = CURRENT_TIMESTAMP
    WHERE id = OLD.laporan_id;
END$$

DELIMITER ;