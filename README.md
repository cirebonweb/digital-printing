# Aplikasi Digital Printing

## Prinsip desain dan stabilitas server

Pertimbangkan prinsip berikut saat membuat atau merevisi kode, dengan prioritas
utama pada stabilitas server:

1. **Stabilitas Server** — kurangi request, proses, query, dan beban server yang
   tidak perlu tanpa mengorbankan keamanan, konsistensi data, atau kejelasan kode.
2. **OOP (Object-Oriented Programming)** — gunakan abstraksi, enkapsulasi, dan
   tanggung jawab objek secara tepat sesuai pola CodeIgniter yang sudah ada.
3. **DRY (Don't Repeat Yourself)** — gunakan helper, trait, service, atau fungsi
   bersama untuk logika yang memang berulang.
4. **SRP (Single Responsibility Principle)** — satu class, method, atau modul
   sebaiknya memiliki satu tanggung jawab yang jelas.
5. **KISS (Keep It Simple)** — pilih solusi yang sederhana, mudah dipahami, dan
   tidak menambahkan kompleksitas tanpa manfaat nyata.
6. **YAGNI (You Aren't Gonna Need It)** — jangan membuat fitur, abstraksi, query,
   atau konfigurasi sebelum benar-benar diperlukan.
7. **SoC (Separation of Concerns)** — pisahkan tanggung jawab route, controller,
   model, view, JavaScript, validasi, dan proses bisnis.


## Konsep Struktur Menu

**Tahap proyek CRUD**

- [x] selesai — dapat dijadikan referensi saat membuat CRUD karena status sudah selesai.
- [r] review — sudah dikerjakan namun belum dilakukan uji coba.
- [p] proses — sedang dikerjakan saat ini.
- [ ] antrian — belum dikerjakan.

```text
Beranda

Transaksi & Laporan
  [ ] Nota Penjualan
  [ ] Laporan Harian
  [ ] Riwayat Pembayaran
  [ ] Riwayat Laporan

Produksi
  [ ] Data Cetak
  [ ] Pengambilan Barang

Bahan Baku
  [ ] Jenis Bahan
  [ ] Bahan & Material
  [ ] Order Bahan
  [ ] Stok Bahan
  [ ] Stok Material
  [ ] Sisa Bahan
  [ ] Limbah Bahan

Master Data
  [x] Data Konsumen (Tipe Konsumen)
  [x] Data Supplier
  [x] Data Mitra
  [x] Data Mesin (Tipe Mesin)
  [p] Data Produk
  [x] Tipe Harga
  [x] Harga Khusus
  [x] Finishing

Pengaturan
  [ ] Pengaturan Situs
  [ ] Pengguna
  [ ] Hak Akses
  [ ] Profil
```
