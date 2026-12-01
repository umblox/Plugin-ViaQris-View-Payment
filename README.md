# ViaQRIS All-in-One untuk PHPNuxBill

Paket gabungan **Payment Gateway ViaQRIS** dan **Plugin Tampilan Pembayaran QRIS (`viaqris_show_payment`)** untuk PHPNuxBill dalam satu repositori (branch `master`). Mendukung instalasi **1-klik** langsung melalui **Plugin Manager** bawaan PHPNuxBill (baik via **URL GitHub** maupun **Upload ZIP**).

## Fitur Utama (v3.2)

- **Instalasi Otomatis Multi-Folder:** Menempatkan file ke `system/paymentgateway/` dan `system/plugin/` sekaligus dalam satu proses install.
- **Anti Double/Triple Charge (Atomic Lock MySQL):** Menggunakan `GET_LOCK('phpnuxbill_pg_trx_{id}')` + `UPDATE ... WHERE id = ? AND status = 1` sebelum memanggil `Package::rechargeUser()`, sehingga bentrokan antara webhook, retry webhook, tombol cek status web, maupun polling aplikasi mobile tidak akan memicu aktivasi ganda.
- **Validasi Kepemilikan Tagihan:** Halaman tampilan QRIS (`plugin/viaqris.php`) memastikan pelanggan hanya dapat membuka tagihan miliknya sendiri dan otomatis mengarahkan ke detail order apabila tagihan sudah berstatus Lunas / Expired.
- **Tampilan QRIS Bersih & Siap Unduh:** Menyediakan tombol **Download QR**, instruksi pembayaran scan/upload galeri, serta tombol cek pembayaran otomatis.

## Struktur Repositori

```text
.
├── paymentgateway/
│   ├── viaqris.php                 -> system/paymentgateway/viaqris.php
│   └── ui/
│       └── viaqris.tpl             -> system/paymentgateway/ui/viaqris.tpl
├── plugin/
│   ├── viaqris.php                 -> system/plugin/viaqris.php
│   └── ui/
│       └── viaqris_view_payment.tpl -> system/plugin/ui/viaqris_view_payment.tpl
└── .github/workflows/
    └── release-zip.yml             -> Auto-build ZIP siap upload ke Plugin Manager
