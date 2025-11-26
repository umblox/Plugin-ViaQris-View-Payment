<?php

function viaqris_show_payment(){
    global $ui;
    //get trx_id
    $id = _get('id');
    if(empty($id)){
        r2(U . "order/package/", 'e', 'Tidak ada ID Transaksi');
    }
    _auth();
    $user = User::_info();
    $ui->assign('_user', $user);

    $trx = ORM::for_table('tbl_payment_gateway')->find_one($id);

    if(empty($trx)){
        r2(U . "order/package/", 'e', 'Transaksi tidak ditemukan');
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
                'Download QR Code pada halaman ini', // Mengacu pada tombol download yang baru kita buat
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

    if(isset($json['url_pambayaran']) && !empty($json['url_pambayaran'])){
        $qr_string = str_replace('\/', '/', $json['url_pambayaran']);
    }

    $ui->assign('qr_string', $qr_string);
    $ui->assign('qr_url', $json['data']['qr_url'] ?? '');
    $ui->assign('checkout_url', $json['data']['checkout_url'] ?? '');
    $ui->assign('payment_name', $json['data']['payment_name'] ?? 'Pembayaran');
    $ui->assign('trxid', $id);
    $ui->assign('_title', 'viaQris Payment Gateway');
    $ui->display('viaqris_view_payment.tpl');
}

?>