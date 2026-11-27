# Dokumentasi

## Mulai dari konteks terkecil

Untuk tugas coding, **jangan membaca semua dokumen**. Ikuti urutan ini:

1. Periksa kode yang sedang dikerjakan dan satu implementasi sejenis sebagai
   pola proyek.
2. Baca hanya migration terkait untuk skema, dan trigger terkait bila tugas
   menyentuh perilaku database.
3. Cari istilah atau kode keputusan (`K-n`) yang relevan di
   [Log Keputusan](./05-keputusan-terkonfirmasi.md), lalu baca bagian kecil di
   sekitarnya. Jangan memuat seluruh log kecuali memang diperlukan.
4. Buka dokumen tambahan hanya bila tugas membutuhkannya: alur umum pada
   [Ringkasan Alur Final](./08-ringkasan-alur-final.md), contoh bahan pada
   [Sampel Bahan](./09-sampel-bahan.md), atau konteks impor pada
   [Migrasi Excel/.mde](./06-migrasi-excel-mde.md).

| Area tugas | Migration | Trigger bila relevan |
|---|---|---|
| Konsumen, supplier, Mitra | `2026-09-30-000001_CreateMasterEksternal.php` | — |
| Produk, mesin, bahan, harga | `2026-09-30-000002_CreateMasterProduk.php` | — |
| Order dan stok | `2026-09-30-000003_CreatePersediaan.php` | `trg_bahan_order_isi.sql` |
| Nota dan pembayaran | `2026-09-30-000004_CreateNota.php` | `trg_nota*.sql` |
| Produksi dan alokasi cetak | `2026-09-30-000005_CreateProduksi.php` | `trg_cetak.sql`, `trg_nota_isi.sql` |
| Laporan | `2026-09-30-000006_CreateLaporan.php` | `trg_laporan.sql` |

Migration adalah acuan struktur database; file `sql/trg_*.sql` adalah acuan
logika trigger. Kode aplikasi yang sudah ada adalah acuan pola implementasi
CRUD. Dokumentasi keputusan menjelaskan aturan bisnis, bukan salinan skema.
Jika aturan berubah, perbarui keputusan terkait dan implementasinya.

`01`–`04` dan `07` disimpan sebagai arsip konsep/audit; jangan membacanya untuk
tugas rutin. Buka arsip hanya bila perlu memahami riwayat atau menyelesaikan
pertanyaan yang tidak terjawab oleh sumber aktif.
