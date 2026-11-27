/**
 * Trigger untuk tabel nota_isi.
 *
 * Ketika item nota ditambah, diubah, atau dihapus,
 * trigger ini memastikan data nota terkait ikut ter-refresh.
 *
 * Karena subtotal dan nettotal dihitung dari nota_isi,
 * perubahan item nota harus memicu update ulang nilai nota.
 */

DELIMITER $$

DROP TRIGGER IF EXISTS trg_nota_isi_after_insert$$
CREATE TRIGGER trg_nota_isi_after_insert
AFTER INSERT ON nota_isi
FOR EACH ROW
BEGIN
    UPDATE nota
    SET updated_at = CURRENT_TIMESTAMP
    WHERE id = NEW.nota_id;
END$$

DROP TRIGGER IF EXISTS trg_nota_isi_after_update$$
CREATE TRIGGER trg_nota_isi_after_update
AFTER UPDATE ON nota_isi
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
END$$

DROP TRIGGER IF EXISTS trg_nota_isi_after_delete$$
CREATE TRIGGER trg_nota_isi_after_delete
AFTER DELETE ON nota_isi
FOR EACH ROW
BEGIN
    UPDATE nota
    SET updated_at = CURRENT_TIMESTAMP
    WHERE id = OLD.nota_id;
END$$

DELIMITER ;