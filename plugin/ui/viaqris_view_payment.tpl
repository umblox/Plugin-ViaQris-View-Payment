{include file="user-ui/header.tpl"}
<!-- user-pages -->

<div class="row">
    <div class="col-md-2"></div>
    <div class="col-md-8">
        <div class="panel mb20 panel-primary panel-hovered">
            <div class="panel-heading">{$payment_name}</div>
            <div class="panel-body">
                {if $qr_string}
                    <div class="panel mb20 panel-primary panel-hovered">
                        <div class="panel-heading">QRIS</div>
                        <div class="panel-body">
                            <center>
                                <img id="qrImage" src="{$qr_string}" alt="QR Code Pembayaran" style="max-width: 280px; height: auto; border: 1px solid #eee; padding: 10px; display: block; margin: 0 auto;">
                                <br>
                                <div class="button-group mt-3">
                                    <button type="button" onclick="downloadQR()" class="btn btn-success btn-sm">Download QR</button>
                                </div>
                            </center>
                        </div>
                    </div>
                    <script>
                        function downloadQR() {
                            var qrImage = document.getElementById('qrImage');
                            var imageUrl = qrImage.src;

                            var link = document.createElement('a');
                            link.href = imageUrl;
                            link.download = 'QRIS_Pembayaran_{$trxid}.png';

                            document.body.appendChild(link);
                            link.click();
                            document.body.removeChild(link);
                            alert('QR Code berhasil diunduh!');
                        }
                    </script>
                {else}
                    <div class="alert alert-warning" role="alert">
                        <strong>Peringatan!</strong> Kode QR pembayaran tidak tersedia. Silakan hubungi administrator atau coba metode pembayaran lain.
                    </div>
                {/if}

                {foreach $instruction $i}
                    <div class="panel mb20 panel-primary panel-hovered">
                        <div class="panel-heading">{$i['title']}</div>
                        <div class="panel-body">
                            <ol>
                                {foreach $i['steps'] $a}
                                    <li>{$a}</li>
                                {/foreach}
                            </ol>
                        </div>
                    </div>
                {/foreach}
            </div>
            <div class="panel-footer">
                <div class="row">
                    {if !empty($checkout_url)}
                        <div class="col-md-6">
                            <a href="{$_url}order/view/{$trxid}/check" class="btn btn-success btn-block">Sudah bayar? Cek Pembayaran</a>
                        </div>
                        <div class="col-md-6">
                            <a href="{$checkout_url}" target="_blank" rel="noopener" class="btn btn-info btn-block">Lihat Halaman Pembayaran</a>
                        </div>
                    {else}
                        <div class="col-md-12">
                            <a href="{$_url}order/view/{$trxid}/check" class="btn btn-success btn-block">Sudah bayar? Cek Pembayaran</a>
                        </div>
                    {/if}
                </div>
            </div>
        </div>
    </div>
</div>

{include file="user-ui/footer.tpl"}
