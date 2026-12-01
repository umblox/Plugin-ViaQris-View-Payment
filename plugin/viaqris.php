<?php

/**
 * PHP Mikrotik Billing (https://github.com/hotspotbilling/phpnuxbill/)
 * Plugin View Payment untuk ViaQRIS
 * Target install: system/plugin/viaqris.php
 **/

function viaqris_show_payment()
{
    global $ui;

    $id = (int) _get('id');
    if ($id <= 0) {
        r2(U . "order/package/", 'e', 'Tidak ada ID Transaksi');
    }

    _auth();
    $user = User::_info();
    $ui->assign('_user', $user);

    // Pengamanan lokal: pastikan pelanggan hanya dapat membuka tagihan miliknya sendiri
    $trx = ORM::for_table('tbl_payment_gateway')
        ->where('username', $user['username'])
        ->find_one($id);

    if (empty($trx)) {
        r2(U . "order/package/", 'e', 'Transaksi tidak ditemukan');
    }

    // Jika tagihan sudah lunas/selesai di DB, langsung arahkan ke detail order agar tidak memicu cek berulang
    if ((int) $trx['status'] === 2) {
        r2(U . "order/view/" . $trx['id'], 's', Lang::T("Transaction has been paid."));
    }
    if (in_array((int) $trx['status'], [3, 4], true)) {
        r2(U . "order/view/" . $trx['id'], 'w', Lang::T("Transaction expired or cancelled."));
    }

    $json = json_decode($trx['pg_request'], true);

    if (!is_array($json) || !isset($json['url_pambayaran'])) {
        r2(U . "order/package/", 'e', 'Format data pembayaran tidak valid.');
    }

    $static_instructions = [
        [
            'title' => 'Pembayaran via QRIS (Scan)',
            'steps' => [
                'Masuk ke aplikasi dompet digital Anda yang telah mendukung QRIS',
                'Pindai/Scan QR Code yang tersedia',
                'Akan muncul detail transaksi. Pastikan data transaksi sudah sesuai',
                'Selesaikan proses pembayaran Anda',
                'Transaksi selesai. Simpan bukti pembayaran Anda'
            ]
        ],
        [
            'title' => 'Pembayaran via QRIS (Mobile - Upload Gambar)',
            'steps' => [
                'Download QR Code pada halaman ini',
                'Masuk ke aplikasi dompet digital Anda yang telah mendukung QRIS',
                'Upload QR Code yang telah di download tadi',
                'Akan muncul detail transaksi. Pastikan data transaksi sudah sesuai',
                'Selesaikan proses pembayaran Anda',
                'Transaksi selesai. Simpan bukti pembayaran Anda'
            ]
        ]
    ];
    $ui->assign('instruction', $static_instructions);

    $qr_string = '';
    if (!empty($json['url_pambayaran'])) {
        $qr_string = str_replace('\/', '/', $json['url_pambayaran']);
    }

    $ui->assign('qr_string', $qr_string);
    $ui->assign('qr_url', $json['data']['qr_url'] ?? '');
    $ui->assign('checkout_url', trim((string) ($json['data']['checkout_url'] ?? '')));
    $ui->assign('payment_name', $json['data']['payment_name'] ?? 'Pembayaran');
    $ui->assign('trxid', $id);
    $ui->assign('_title', 'viaQris Payment Gateway');
    $ui->display('viaqris_view_payment.tpl');
}
