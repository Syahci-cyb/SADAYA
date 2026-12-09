<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kuitansi Donasi MPS Indonesia</title>
    <style>
        body {
            font-family: 'Segoe UI', Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: #2d3748;
            background-color: #f7fafc;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
        }
        .header {
            background: linear-gradient(135deg, #10b981 0%, #047857 100%);
            color: #ffffff;
            padding: 35px 20px;
            text-align: center;
        }
        .header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 14px;
            opacity: 0.9;
        }
        .content {
            padding: 30px 25px;
        }
        .thank-you-box {
            background-color: #f0fdf4;
            border-left: 4px solid #10b981;
            padding: 15px;
            border-radius: 4px 8px 8px 4px;
            margin-bottom: 25px;
        }
        .thank-you-title {
            font-size: 16px;
            font-weight: 700;
            color: #065f46;
            margin: 0 0 5px 0;
        }
        .thank-you-desc {
            font-size: 14px;
            color: #374151;
            margin: 0;
        }
        .section-title {
            font-size: 14px;
            font-weight: 700;
            color: #047857;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #ecfdf5;
            padding-bottom: 6px;
            margin-top: 25px;
            margin-bottom: 15px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .data-table td {
            padding: 10px 12px;
            border-bottom: 1px solid #edf2f7;
            font-size: 14px;
            vertical-align: top;
        }
        .data-table td.label {
            font-weight: 600;
            color: #718096;
            width: 40%;
        }
        .data-table td.value {
            color: #1a202c;
        }
        .badge-success {
            background-color: #d1fae5;
            color: #065f46;
            padding: 2px 8px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .amount-highlight {
            font-size: 20px;
            font-weight: 700;
            color: #10b981;
        }
        .message-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 15px;
            font-style: italic;
            font-size: 13px;
            color: #4a5568;
            margin-top: 5px;
        }
        .footer {
            background-color: #f8fafc;
            padding: 25px;
            text-align: center;
            font-size: 12px;
            color: #a0aec0;
            border-top: 1px solid #edf2f7;
        }
        .btn {
            display: inline-block;
            background-color: #10b981;
            color: #ffffff !important;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            margin-top: 20px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(16, 185, 129, 0.2);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Kuitansi Donasi</h2>
            <p>Masyarakat Peduli Sesama (MPS) Indonesia</p>
        </div>

        <div class="content">
            <div class="thank-you-box">
                <h4 class="thank-you-title">Terima Kasih, Orang Baik!</h4>
                <p class="thank-you-desc">
                    Donasi Anda telah kami terima dan berhasil divalidasi. Setiap kontribusi Anda membawa sejuta harapan bagi saudara-saudara kita yang membutuhkan.
                </p>
            </div>

            <div class="section-title">Detail Transaksi</div>
            <table class="data-table">
                <tr>
                    <td class="label">No. Transaksi (Order ID)</td>
                    <td class="value"><strong><?php echo e($donation->order_id); ?></strong></td>
                </tr>
                <tr>
                    <td class="label">Nama Donatur</td>
                    <td class="value">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($donation->is_anonymous): ?>
                            <em>Anonim (Hamba Allah)</em>
                        <?php else: ?>
                            <?php echo e($donation->donor_name); ?>

                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <td class="label">Jumlah Donasi</td>
                    <td class="value"><span class="amount-highlight">Rp <?php echo e(number_format($donation->amount, 0, ',', '.')); ?></span></td>
                </tr>
                <tr>
                    <td class="label">Tujuan Donasi (Campaign)</td>
                    <td class="value"><strong><?php echo e($donation->campaign->title); ?></strong></td>
                </tr>
                <tr>
                    <td class="label">Metode Pembayaran</td>
                    <td class="value"><?php echo e($donation->payment_method_label); ?></td>
                </tr>
                <tr>
                    <td class="label">Waktu Pembayaran</td>
                    <td class="value">
                        <?php echo e(($donation->paid_at ?? $donation->created_at)->translatedFormat('d F Y H:i')); ?> WIB
                    </td>
                </tr>
                <tr>
                    <td class="label">Status Pembayaran</td>
                    <td class="value"><span class="badge-success">Tervalidasi / Lunas</span></td>
                </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($donation->message): ?>
                    <tr>
                        <td class="label">Pesan / Doa Donatur</td>
                        <td class="value">
                            <div class="message-box">
                                "<?php echo e($donation->message); ?>"
                            </div>
                        </td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </table>

            <p style="text-align: center; margin-top: 30px;">
                <a href="<?php echo e(url('/')); ?>" class="btn">Kunjungi Website MPS</a>
            </p>
        </div>

        <div class="footer">
            <p>Email ini dikirim secara otomatis sebagai tanda bukti donasi yang telah divalidasi.</p>
            <p>&copy; <?php echo e(date('Y')); ?> MPS Indonesia. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
<?php /**PATH /home/syahlia/WEBSITE/WEBSI/resources/views/emails/donation_receipt.blade.php ENDPATH**/ ?>