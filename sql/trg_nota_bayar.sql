/**
 * Trigger untuk tabel nota_bayar.
 *
 * Ketika pembayaran ditambah, diubah, atau dihapus,
 * trigger ini memastikan total bayar dan sisa pada nota ter-update,
 * serta header laporan harian pada tanggal yang sama ikut dihitung ulang.
 *
 * Karena bayar dan sisa berasal dari nota_bayar,
 * setiap perubahan pembayaran harus memicu kalkulasi ulang pada nota.
 *
 * Rantai: UPDATE nota / laporan (hanya menyentuh updated_at) ->
 * memicu trg_nota_before_update / trg_laporan_before_update
 * (lihat trg_nota.sql dan trg_laporan.sql).
 *
 * Disesuaikan dengan migrasi CreateNota & CreateLaporan:
 * - kolom uang_bayar, tgl_bayar tetap ada
 * - laporan.tunai/transfer dihitung per tanggal (K-27)
 */

DELIMITER $$

DROP TRIGGER IF EXISTS trg_nota_bayar_after_insert$$
CREATE TRIGGER trg_nota_bayar_after_insert
AFTER INSERT ON nota_bayar
FOR EACH ROW
BEGIN
    UPDATE nota
    SET updated_at = CURRENT_TIMESTAMP
    WHERE id = NEW.nota_id;

    UPDATE laporan
    SET updated_at = CURRENT_TIMESTAMP
    WHERE tanggal = NEW.tgl_bayar;
END$$

DROP TRIGGER IF EXISTS trg_nota_bayar_after_update$$
CREATE TRIGGER trg_nota_bayar_after_update
AFTER UPDATE ON nota_bayar
FOR EACH ROW
BEGIN
    UPDATE nota
    SET updated_at = CURRENT_TIMESTAMP
    WHERE id = OLD.nota_id;

    IF NEW.nota_id <> OLD.nota_id THEN
        UPDATE nota
        SET updated_at = CURRENT_TIMESTAMP
        WHERE id = NEW.nota_id;
    END IF;

    UPDATE laporan
    SET updated_at = CURRENT_TIMESTAMP
    WHERE tanggal = OLD.tgl_bayar;

    IF NEW.tgl_bayar <> OLD.tgl_bayar THEN
        UPDATE laporan
        SET updated_at = CURRENT_TIMESTAMP
        WHERE tanggal = NEW.tgl_bayar;
    END IF;
END$$

DROP TRIGGER IF EXISTS trg_nota_bayar_after_delete$$
CREATE TRIGGER trg_nota_bayar_after_delete
AFTER DELETE ON nota_bayar
FOR EACH ROW
BEGIN
    UPDATE nota
    SET updated_at = CURRENT_TIMESTAMP
    WHERE id = OLD.nota_id;

    UPDATE laporan
    SET updated_at = CURRENT_TIMESTAMP
    WHERE tanggal = OLD.tgl_bayar;
END$$

DELIMITER ;