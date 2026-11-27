/**
 * Trigger untuk tabel cetak (poros produksi) dan cetak_isi (alokasi item).
 *
 * Acuan keputusan:
 * - K-65/K-88: is_cetak adalah tombol eksekusi satu arah (0 -> 1). Begitu
 *   berpindah 0 -> 1, trigger menjalankan tiga efek: (1) memotong
 *   bahan_stok, (2) memunculkan tepat satu bahan_sisa ATAU bahan_limbah
 *   ATAU tidak ada, (3) memperbarui status ringkas nota_isi.
 * - K-75: cabang sisa vs limbah ditentukan lebar sisa vs mesin.min_lebar.
 * - K-50: pada cabang sisa, panjang sisa < mesin.min_panjang -> tidak
 *   layak -> bahan_limbah (bukan pemilih cabang).
 * - K-48: geometri sisa = (bahan.lebar - cetak.lebar) x cetak.panjang;
 *   spanduk 2,58 m dari roll 3,2 m menyisakan strip selebar 0,62 m.
 * - K-55/K-71: mesin print_area = 0 langsung habis: potong luas saja,
 *   tanpa baris sisa/limbah.
 * - K-78: nota_isi.status_cetak = ringkas MIN(status) seluruh file cetak
 *   yang memuat item lewat cetak_isi; tabel cetak sumber kebenaran.
 * - K-87: alokasi baru (mis. cetak ulang) ikut menurunkan status ringkas
 *   karena dihitung dengan MIN.
 *
 * Rumus pemotongan (disetujui pemilik, sesi 2026-10-01):
 * - Sumber roll (cetak.bahan_stok_id terisi):
 *     pakai += cetak.luas + luas_strip
 *   luas_strip = sisa_lebar x cetak.panjang, hanya dihitung bila strip
 *   sisa/limbah benar-benar dibuat (print_area = 1, lebar sisa > 0,
 *   panjang cetak > 0).
 * - Sumber potongan sisa (cetak.bahan_sisa_id terisi):
 *     bahan_sisa.luas = GREATEST(luas - cetak.luas, 0)
 *     status 1 Dipakai / 2 Habis; roll TIDAK disentuh dan tidak dibuat
 *     strip baru dari potongan (disederhanakan).
 * - mesin.min_lebar / min_panjang NULL diperlakukan 0 (tanpa batas).
 * - Status ringkas hanya diperbarui bila file sudah dieksekusi
 *   (is_cetak = 1), sesuai K-65 penanda sah.
 *
 * Rantai pemicu (tanpa putaran):
 * - trg_cetak_after_update -> bahan_stok / bahan_sisa / insert bahan_sisa
 *   ATAU bahan_limbah -> update nota_isi.status_cetak
 * - update nota_isi memicu trg_nota_isi_after_update (updated_at nota)
 *   lalu trg_nota_before_update (hitung ulang header); tidak kembali ke
 *   tabel cetak.
 * - Status ringkas tidak dihitung ulang saat file cetak dihapus (FK
 *   CASCADE pada cetak_isi); pembatalan yang benar lewat status 5 Batal.
 *
 * Pemasangan: migrasi CreateTrigger (membaca sql/trg_*.sql) atau mysql /
 * phpMyAdmin ke DB Live. Idempoten (DROP TRIGGER IF EXISTS).
 */

DELIMITER $$

DROP TRIGGER IF EXISTS trg_cetak_after_update$$
CREATE TRIGGER trg_cetak_after_update
AFTER UPDATE ON cetak
FOR EACH ROW
BEGIN
    DECLARE v_lebar_bahan  DECIMAL(7,2) DEFAULT NULL;
    DECLARE v_print_area   TINYINT      DEFAULT 0;
    DECLARE v_min_lebar    DECIMAL(5,2) DEFAULT 0;
    DECLARE v_min_panjang  DECIMAL(5,2) DEFAULT 0;
    DECLARE v_sisa_lebar   DECIMAL(7,2) DEFAULT 0;
    DECLARE v_luas_strip   DECIMAL(9,2) DEFAULT 0;
    DECLARE v_potong       DECIMAL(9,2) DEFAULT 0;
    DECLARE v_pakai_baru   DECIMAL(9,2) DEFAULT 0;

    -- (A) Eksekusi satu arah: is_cetak 0 -> 1 (K-65/K-88).
    IF OLD.is_cetak = 0 AND NEW.is_cetak = 1 THEN

        -- A1. Potongan sisa yang dipakai sebagai sumber dikurangi luasnya.
        --     Urutan SET penting: status dihitung dari luas sebelum dikurangi.
        IF NEW.bahan_sisa_id IS NOT NULL THEN
            UPDATE bahan_sisa
            SET status = CASE WHEN luas - NEW.luas <= 0 THEN 2 ELSE 1 END,
                luas = GREATEST(luas - NEW.luas, 0),
                updated_at = CURRENT_TIMESTAMP
            WHERE id = NEW.bahan_sisa_id;
        END IF;

        -- A2. Strip sisa/limbah hanya untuk roll + mesin berdimensi.
        IF NEW.bahan_stok_id IS NOT NULL THEN
            SET v_potong = NEW.luas;

            IF NEW.mesin_id IS NOT NULL THEN
                SELECT b.lebar
                  INTO v_lebar_bahan
                  FROM bahan_stok bs
                  JOIN bahan b ON b.id = bs.bahan_id
                 WHERE bs.id = NEW.bahan_stok_id;

                SELECT m.print_area,
                       COALESCE(m.min_lebar, 0),
                       COALESCE(m.min_panjang, 0)
                  INTO v_print_area, v_min_lebar, v_min_panjang
                  FROM mesin m
                 WHERE m.id = NEW.mesin_id;

                IF v_print_area = 1 AND v_lebar_bahan IS NOT NULL THEN
                    SET v_sisa_lebar = v_lebar_bahan - NEW.lebar;

                    IF v_sisa_lebar > 0 AND NEW.panjang > 0 THEN
                        SET v_luas_strip = ROUND(v_sisa_lebar * NEW.panjang, 2);
                        SET v_potong = NEW.luas + v_luas_strip;

                        -- A3. Tepat satu cabang per file (K-75); panjang
                        --     hanya menilai kelayakan di cabang sisa (K-50).
                        IF v_sisa_lebar < v_min_lebar THEN
                            INSERT INTO bahan_limbah
                                (cetak_id, bahan_stok_id, lebar, panjang, luas,
                                 keterangan, user_id, created_at, updated_at)
                            VALUES
                                (NEW.id, NEW.bahan_stok_id, v_sisa_lebar,
                                 NEW.panjang, v_luas_strip,
                                 CONCAT('Sisa lebar ', v_sisa_lebar,
                                        ' m di bawah min_lebar mesin (K-75) - file ',
                                        NEW.kode),
                                 NEW.user_id, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
                        ELSEIF NEW.panjang < v_min_panjang THEN
                            INSERT INTO bahan_limbah
                                (cetak_id, bahan_stok_id, lebar, panjang, luas,
                                 keterangan, user_id, created_at, updated_at)
                            VALUES
                                (NEW.id, NEW.bahan_stok_id, v_sisa_lebar,
                                 NEW.panjang, v_luas_strip,
                                 CONCAT('Sisa panjang ', NEW.panjang,
                                        ' m di bawah min_panjang mesin (K-50) - file ',
                                        NEW.kode),
                                 NEW.user_id, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
                        ELSE
                            INSERT INTO bahan_sisa
                                (cetak_id, bahan_stok_id, lebar, panjang, luas,
                                 status, keterangan, created_at, updated_at)
                            VALUES
                                (NEW.id, NEW.bahan_stok_id, v_sisa_lebar,
                                 NEW.panjang, v_luas_strip, 0,
                                 CONCAT('Sisa otomatis file ', NEW.kode),
                                 CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
                        END IF;
                    END IF;
                END IF;
            END IF;

            -- A4. Potong roll: luas terpakai + strip yang ikut keluar.
            --     v_pakai_baru dihitung dulu karena SET MySQL memakai nilai
            --     yang sudah ter-update bila pakai dirujuk sesudah diisi.
            SELECT pakai + v_potong
              INTO v_pakai_baru
              FROM bahan_stok
             WHERE id = NEW.bahan_stok_id;

            UPDATE bahan_stok
            SET pakai = v_pakai_baru,
                status = CASE WHEN v_pakai_baru >= masuk THEN 2 ELSE status END,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = NEW.bahan_stok_id;
        END IF;
    END IF;

    -- (B) Status ringkas nota_isi (K-78): MIN dari seluruh file terkait.
    IF NEW.is_cetak = 1 AND (OLD.is_cetak = 0 OR OLD.status <> NEW.status) THEN
        UPDATE nota_isi ni
        SET ni.status_cetak = (
                SELECT COALESCE(MIN(c2.status), ni.status_cetak)
                FROM cetak_isi ci
                JOIN cetak c2 ON c2.id = ci.cetak_id
                WHERE ci.nota_isi_id = ni.id
            ),
            ni.updated_at = CURRENT_TIMESTAMP
        WHERE ni.id IN (
            SELECT ci2.nota_isi_id
            FROM cetak_isi ci2
            WHERE ci2.cetak_id = NEW.id
        );
    END IF;
END$$
DROP TRIGGER IF EXISTS trg_cetak_isi_after_insert$$
CREATE TRIGGER trg_cetak_isi_after_insert
AFTER INSERT ON cetak_isi
FOR EACH ROW
BEGIN
    UPDATE nota_isi ni
    SET ni.status_cetak = (
            SELECT COALESCE(MIN(c2.status), ni.status_cetak)
            FROM cetak_isi ci
            JOIN cetak c2 ON c2.id = ci.cetak_id
            WHERE ci.nota_isi_id = ni.id
        ),
        ni.updated_at = CURRENT_TIMESTAMP
    WHERE ni.id = NEW.nota_isi_id;
END$$

DROP TRIGGER IF EXISTS trg_cetak_isi_after_update$$
CREATE TRIGGER trg_cetak_isi_after_update
AFTER UPDATE ON cetak_isi
FOR EACH ROW
BEGIN
    IF NEW.nota_isi_id <> OLD.nota_isi_id THEN
        -- Item lama: hitung ulang hanya bila masih punya file lain.
        IF EXISTS (SELECT 1 FROM cetak_isi WHERE nota_isi_id = OLD.nota_isi_id) THEN
            UPDATE nota_isi ni
            SET ni.status_cetak = (
                    SELECT COALESCE(MIN(c2.status), ni.status_cetak)
                    FROM cetak_isi ci
                    JOIN cetak c2 ON c2.id = ci.cetak_id
                    WHERE ci.nota_isi_id = ni.id
                ),
                ni.updated_at = CURRENT_TIMESTAMP
            WHERE ni.id = OLD.nota_isi_id;
        END IF;

        -- Item baru langsung dirangkum ulang.
        UPDATE nota_isi ni
        SET ni.status_cetak = (
                SELECT COALESCE(MIN(c2.status), ni.status_cetak)
                FROM cetak_isi ci
                JOIN cetak c2 ON c2.id = ci.cetak_id
                WHERE ci.nota_isi_id = ni.id
            ),
            ni.updated_at = CURRENT_TIMESTAMP
        WHERE ni.id = NEW.nota_isi_id;
    END IF;
END$$

DROP TRIGGER IF EXISTS trg_cetak_isi_after_delete$$
CREATE TRIGGER trg_cetak_isi_after_delete
AFTER DELETE ON cetak_isi
FOR EACH ROW
BEGIN
    IF EXISTS (SELECT 1 FROM cetak_isi WHERE nota_isi_id = OLD.nota_isi_id) THEN
        UPDATE nota_isi ni
        SET ni.status_cetak = (
                SELECT COALESCE(MIN(c2.status), ni.status_cetak)
                FROM cetak_isi ci
                JOIN cetak c2 ON c2.id = ci.cetak_id
                WHERE ci.nota_isi_id = ni.id
            ),
            ni.updated_at = CURRENT_TIMESTAMP
        WHERE ni.id = OLD.nota_isi_id;
    END IF;
END$$

DELIMITER ;
