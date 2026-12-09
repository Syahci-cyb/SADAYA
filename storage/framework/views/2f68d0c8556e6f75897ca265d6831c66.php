<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Donasi Baru Perlu Divalidasi</title>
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
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #ffffff;
            padding: 30px 20px;
            text-align: center;
        }
        .header h2 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 14px;
            opacity: 0.9;
        }
        .content {
            padding: 30px 25px;
        }
        .alert-box {
            background-color: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            border-radius: 4px 8px 8px 4px;
            margin-bottom: 25px;
        }
        .alert-title {
            font-size: 15px;
            font-weight: 700;
            color: #92400e;
            margin: 0 0 5px 0;
        }
        .alert-desc {
            font-size: 13px;
            color: #78350f;
            margin: 0;
        }
        .section-title {
            font-size: 14px;
            font-weight: 700;
            color: #d97706;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #fef3c7;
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
        .amount-highlight {
            font-size: 20px;
            font-weight: 700;
            color: #d97706;
        }
        .btn {
            display: inline-block;
            background-color: #d97706;
            color: #ffffff !important;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            margin-top: 20px;
            text-align: center;
        }
        .footer {
            background-color: #f8fafc;
            padding: 25px;
            text-align: center;
            font-size: 12px;
            color: #a0aec0;
            border-top: 1px solid #edf2f7;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Donasi Baru Perlu Divalidasi</h2>
            <p>Masyarakat Peduli Sesama (MPS) Indonesia</p>
        </div>

        <div class="content">
            <div class="alert-box">
                <h4 class="alert-title">Aksi Diperlukan</h4>
                <p class="alert-desc">
                    Ada donasi baru yang menunggu validasi Anda. Silakan cocokkan data transfer dan validasi melalui panel admin.
                </p>
            </div>

            <div class="section-title">Data Donatur</div>
            <table class="data-table">
                <tr>
                    <td class="label">Nama Donatur</td>
                    <td class="value"><strong><?php echo e($donation->donor_name ?? 'Anonim (Hamba Allah)'); ?></strong></td>
                </tr>
                <tr>
                    <td class="label">No. Telepon</td>
                    <td class="value"><strong><?php echo e($donation->donor_phone ?? '-'); ?></strong></td>
                </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($donation->donor_email): ?>
                <tr>
                    <td class="label">Email</td>
                    <td class="value"><?php echo e($donation->donor_email); ?></td>
                </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </table>

            <div class="section-title">Detail Donasi</div>
            <table class="data-table">
                <tr>
                    <td class="label">Order ID</td>
                    <td class="value"><strong><?php echo e($donation->order_id); ?></strong></td>
                </tr>
                <tr>
                    <td class="label">Program Donasi</td>
                    <td class="value"><strong><?php echo e($campaign->title); ?></strong></td>
                </tr>
                <tr>
                    <td class="label">Jumlah Donasi</td>
                    <td class="value"><span class="amount-highlight">Rp <?php echo e(number_format($donation->amount, 0, ',', '.')); ?></span></td>
                </tr>
                <tr>
                    <td class="label">Metode Pembayaran</td>
                    <td class="value"><?php echo e($donation->payment_method_label); ?></td>
                </tr>
                <tr>
                    <td class="label">Waktu Donasi</td>
                    <td class="value"><?php echo e($donation->created_at->translatedFormat('d F Y H:i')); ?> WIB</td>
                </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($donation->message): ?>
                <tr>
                    <td class="label">Pesan / Doa</td>
                    <td class="value"><em>"<?php echo e($donation->message); ?>"</em></td>
                </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </table>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($donation->bukti_transfer): ?>
            <div class="section-title">Bukti Transfer</div>
            <p style="font-size: 13px; color: #718096; margin-bottom: 10px;">
                Bukti transfer terlampir. Silakan download dan cocokkan dengan data transfer.
            </p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <p style="text-align: center; margin-top: 30px;">
                <a href="<?php echo e(url('/gba-mpsi/donations')); ?>" class="btn">Buka Panel Admin</a>
            </p>
        </div>

        <div class="footer">
            <p>Email ini dikirim otomatis ketika ada donasi baru yang perlu divalidasi.</p>
            <p>&copy; <?php echo e(date('Y')); ?> MPS Indonesia. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
<?php /**PATH /home/syahlia/WEBSITE/WEBSI/resources/views/emails/new_donation_notification.blade.php ENDPATH**/ ?>