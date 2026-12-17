<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tes Midtrans Snap</title>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ config('midtrans.client_key') }}"></script>
</head>
<body style="font-family: sans-serif; padding: 40px;">
    <h2>Tes Pembayaran Sewa Tenda (Rp 104.000)</h2>
    <button id="pay-button" style="padding: 12px 24px; font-size: 16px; cursor: pointer;">
        Bayar Sekarang
    </button>

    <script>
        document.getElementById('pay-button').addEventListener('click', function () {
            window.snap.pay('{{ $snapToken }}', {
                onSuccess: function (result) {
                    alert('Pembayaran berhasil!');
                    console.log(result);
                },
                onPending: function (result) {
                    alert('Menunggu pembayaran (cek nomor VA / QRIS).');
                    console.log(result);
                },
                onError: function (result) {
                    alert('Pembayaran gagal!');
                    console.log(result);
                },
                onClose: function () {
                    alert('Popup ditutup sebelum selesai bayar.');
                }
            });
        });
    </script>
</body>
</html>
