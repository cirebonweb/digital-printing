/**
 * Trigger : bahan_order_isi -> bahan_order
 * bahan_order.total_qty = SUM(bahan_order_isi.qty_paket)
 * bahan_order.subtotal  = SUM(bahan_order_isi.jumlah)
 * bahan_order.total     = bahan_order.subtotal + bahan_order.ongkir
 *
 * Disesuaikan dengan migrasi CreatePersediaan (2026-09-30-000003):
 * - kolom `qty` pada bahan_order_isi sudah TIDAK ADA, diganti `qty_paket`
 * - rumus total = subtotal + ongkir (pola lama; sama dengan hitungTotal()
 *   pada public/page/bahan_order.min.js; kolom `diskon` hanya warisan,
 *   tidak dipakai pada form order)
 *
 * Pemicu ini membuat header ikut terbarui setiap item ditambah/diubah/dihapus;
 * halaman detail memanggil /bahan-order/gettotal untuk membaca hasilnya.
 * File ini idempoten: DROP TRIGGER IF EXISTS sebelum CREATE.
 */

DELIMITER $$

DROP TRIGGER IF EXISTS trg_bahan_order_isi_after_insert$$
CREATE TRIGGER trg_bahan_order_isi_after_insert
AFTER INSERT ON bahan_order_isi
FOR EACH ROW
BEGIN
    UPDATE bahan_order
    SET total_qty = (SELECT COALESCE(SUM(qty_paket), 0) FROM bahan_order_isi WHERE bahan_order_id = NEW.bahan_order_id),
        subtotal = (SELECT COALESCE(SUM(jumlah), 0) FROM bahan_order_isi WHERE bahan_order_id = NEW.bahan_order_id),
        total = (SELECT COALESCE(SUM(jumlah), 0) FROM bahan_order_isi WHERE bahan_order_id = NEW.bahan_order_id) + ongkir
    WHERE id = NEW.bahan_order_id;
END$$

DROP TRIGGER IF EXISTS trg_bahan_order_isi_after_update$$
CREATE TRIGGER trg_bahan_order_isi_after_update
AFTER UPDATE ON bahan_order_isi
FOR EACH ROW
BEGIN
    UPDATE bahan_order
    SET total_qty = (SELECT COALESCE(SUM(qty_paket), 0) FROM bahan_order_isi WHERE bahan_order_id = OLD.bahan_order_id),
        subtotal = (SELECT COALESCE(SUM(jumlah), 0) FROM bahan_order_isi WHERE bahan_order_id = OLD.bahan_order_id),
        total = (SELECT COALESCE(SUM(jumlah), 0) FROM bahan_order_isi WHERE bahan_order_id = OLD.bahan_order_id) + ongkir
    WHERE id = OLD.bahan_order_id;

    UPDATE bahan_order
    SET total_qty = (SELECT COALESCE(SUM(qty_paket), 0) FROM bahan_order_isi WHERE bahan_order_id = NEW.bahan_order_id),
        subtotal = (SELECT COALESCE(SUM(jumlah), 0) FROM bahan_order_isi WHERE bahan_order_id = NEW.bahan_order_id),
        total = (SELECT COALESCE(SUM(jumlah), 0) FROM bahan_order_isi WHERE bahan_order_id = NEW.bahan_order_id) + ongkir
    WHERE id = NEW.bahan_order_id;
END$$

DROP TRIGGER IF EXISTS trg_bahan_order_isi_after_delete$$
CREATE TRIGGER trg_bahan_order_isi_after_delete
AFTER DELETE ON bahan_order_isi
FOR EACH ROW
BEGIN
    UPDATE bahan_order
    SET total_qty = (SELECT COALESCE(SUM(qty_paket), 0) FROM bahan_order_isi WHERE bahan_order_id = OLD.bahan_order_id),
        subtotal = (SELECT COALESCE(SUM(jumlah), 0) FROM bahan_order_isi WHERE bahan_order_id = OLD.bahan_order_id),
        total = (SELECT COALESCE(SUM(jumlah), 0) FROM bahan_order_isi WHERE bahan_order_id = OLD.bahan_order_id) + ongkir
    WHERE id = OLD.bahan_order_id;
END$$

DELIMITER ;