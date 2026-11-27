<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Pemasangan trigger MySQL/MariaDB dari file sql/trg_*.sql.
 *
 * Konsep (permintaan pemilik, sesi 2026-10-01):
 * - Sumber kebenaran logika trigger tetap file `sql/trg_*.sql` (dipakai saat
 *   penerapan ke DB Live lewat mysql/phpMyAdmin).
 * - Migrasi ini hanya MENJALANKAN file-file tersebut sehingga trigger bisa
 *   diuji langsung lewat `php spark migrate` tanpa skrip tambahan.
 * - Karena membaca file .sql, revisi apa pun otomatis ikut; tidak perlu
 *   menyinkronkan dua tempat.
 * - `down()` menghapus semua trigger (rollback aman lewat
 *   `php spark migrate:rollback`).
 *
 * Urutan penerapan daftar file (alphabetis, aman karena hanya ada satu
 * trigger per tabel per aksi):
 * trg_bahan_order_isi, trg_cetak, trg_laporan, trg_nota, trg_nota_bayar,
 * trg_nota_isi.
 */
class CreateTrigger extends Migration
{
    public function up()
    {
        $files = $this->sqlFiles();

        if ($files === []) {
            throw new \RuntimeException(
                'File sql/trg_*.sql tidak ditemukan. Folder sql harus ikut ter-deploy agar trigger dapat dipasang.'
            );
        }

        foreach ($files as $path) {
            foreach ($this->statements($path) as $sql) {
                if ($this->db->query($sql) === false) {
                    throw new \RuntimeException(
                        'Gagal menjalankan isi ' . basename($path) . ': ' . ($this->db->error()['message'] ?? 'Unknown database error')
                    );
                }
            }
        }
    }

    public function down()
    {
        foreach ($this->sqlFiles() as $path) {
            foreach ($this->statements($path) as $sql) {
                if (preg_match('/CREATE\s+TRIGGER\s+`?(\w+)`?/i', $sql, $match)) {
                    $this->db->query('DROP TRIGGER IF EXISTS `' . $match[1] . '`');
                }
            }
        }
    }

    /**
     * Daftar file sql/trg_*.sql (alphabetis).
     */
    private function sqlFiles(): array
    {
        $files = glob(ROOTPATH . 'sql' . DIRECTORY_SEPARATOR . 'trg_*.sql') ?: [];
        sort($files);

        return $files;
    }

    /**
     * Memecah satu file .sql menjadi statement individual.
     *
     * File memakai sintaks klien MySQL (DELIMITER $$); DELIMITER dibuang dan
     * setiap potongan dipisah dengan $$ sehingga badan trigger yang berisi
     * titik-koma tetap utuh sebagai satu statement.
     *
     * @return array<string>
     */
    private function statements(string $path): array
    {
        $content = file_get_contents($path);
        if ($content === false) {
            throw new \RuntimeException('Gagal membaca file trigger: ' . $path);
        }

        // Buang baris perintah klien DELIMITER (bukan SQL server).
        $content = preg_replace('/^\s*DELIMITER\s+\S+\s*$/mi', '', $content);

        $statements = [];
        foreach (explode('$$', $content) as $chunk) {
            $chunk = trim($chunk);
            if ($chunk !== '') {
                $statements[] = $chunk;
            }
        }

        return $statements;
    }
}