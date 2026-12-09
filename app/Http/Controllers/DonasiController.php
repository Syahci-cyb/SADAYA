<?php

namespace App\Http\Controllers;

use App\Jobs\SendTelegramNotification;
use App\Mail\NewDonationNotificationMail;
use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class DonasiController extends Controller
{
    public function create(string $slug)
    {
        $campaign = Campaign::where('slug', $slug)
            ->where('is_active', true)
            ->with('category')
            ->withCount(['donations as donations_paid_count' => function ($query) {
                $query->where('payment_status', 'paid');
            }])
            ->firstOrFail();

        return view('frontend.donasi.create', compact('campaign'));
    }

    public function store(Request $request, string $slug): RedirectResponse
    {
        $campaign = Campaign::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $rules = [
            'amount' => ['required', 'numeric', 'min:10000', 'max:100000000'],
            'is_anonymous' => ['sometimes', 'boolean'],
            'message' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'string', 'in:btn_syariah,jateng_syariah,bri,bsi,qris'],
            'bukti_transfer' => ['required', 'image', 'max:5120'],
        ];

        if (! auth()->check()) {
            $rules['donor_name'] = ['required', 'string', 'max:255'];
            $rules['donor_email'] = ['nullable', 'email', 'max:255'];
            $rules['donor_phone'] = ['required', 'string', 'max:20'];
        } else {
            $rules['donor_phone'] = ['required', 'string', 'max:20'];
        }

        $validated = $request->validate($rules, [
            'amount.required' => 'Jumlah donasi wajib diisi.',
            'amount.numeric' => 'Jumlah donasi harus berupa angka.',
            'amount.min' => 'Jumlah donasi minimal Rp 10.000.',
            'donor_name.required' => 'Nama wajib diisi.',
            'donor_phone.required' => 'Nomor telepon wajib diisi.',
            'donor_email.email' => 'Format email tidak valid.',
            'message.max' => 'Pesan maksimal 500 karakter.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
            'bukti_transfer.required' => 'Bukti transfer wajib diupload.',
            'bukti_transfer.image' => 'Bukti transfer harus berupa gambar.',
            'bukti_transfer.max' => 'Ukuran bukti transfer maksimal 5MB.',
        ]);
        $amount = (int) $validated['amount'];
        $orderId = 'DNT-'.Str::uuid();

        $buktiPath = null;
        if ($request->hasFile('bukti_transfer')) {
            $file = $request->file('bukti_transfer');
            $filename = 'bukti_'.$orderId.'.'.$file->getClientOriginalExtension();
            $buktiPath = $file->storeAs('bukti_transfer', $filename, 'uploads');
        }

        $paymentMethodLabels = [
            'btn_syariah' => 'Bank BTN Syariah / BSN',
            'jateng_syariah' => 'Bank Jateng Syariah',
            'bri' => 'Bank BRI',
            'bsi' => 'Bank Syariah Indonesia (BSI)',
            'qris' => 'QRIS',
        ];

        $donorName = $validated['donor_name'] ?? auth()->user()?->name ?? 'Anonim';
        $paymentMethod = $paymentMethodLabels[$validated['payment_method']] ?? $validated['payment_method'];
        $validationUrl = config('app.url').'/gba-mpsi/validasi-donasi';

        $donation = Donation::create([
            'order_id' => $orderId,
            'user_id' => auth()->id(),
            'campaign_id' => $campaign->id,
            'category_id' => $campaign->category_id,
            'amount' => $amount,
            'platform_fee' => 0,
            'payment_method' => $validated['payment_method'],
            'payment_status' => 'pending',
            'is_anonymous' => $validated['is_anonymous'] ?? false,
            'message' => $validated['message'] ?? null,
            'donor_name' => $donorName,
            'donor_email' => $validated['donor_email'] ?? auth()->user()?->email,
            'donor_phone' => $validated['donor_phone'],
            'bukti_transfer' => $buktiPath,
        ]);

        try {
            Mail::to('mpsi260325@gmail.com')
                ->send(new NewDonationNotificationMail($donation, $campaign));
        } catch (\Exception $e) {
            Log::error('Gagal mengirim email notifikasi donasi ke admin: '.$e->getMessage());
        }

        $telegramMessage = "🔔 <b>DONASI BARU - MPS Indonesia</b>\n\n"
            ."👤 Donatur: <b>{$donorName}</b>\n"
            ."📱 Telepon: {$validated['donor_phone']}\n"
            .'💰 Nominal: Rp '.number_format($amount, 0, ',', '.')."\n"
            ."📋 Program: <b>{$campaign->title}</b>\n"
            ."🏦 Metode: {$paymentMethod}\n"
            .'⏰ Waktu: '.now()->format('d M Y, H:i')."\n\n"
            .'⚠️ <i>Menunggu validasi!</i>';

        SendTelegramNotification::dispatch($telegramMessage, '✅ Validasi Sekarang', $validationUrl);

        return redirect()->route('frontend.donations.success', $orderId);
    }

    public function success(string $orderId)
    {
        $donation = Donation::where('order_id', $orderId)
            ->with('campaign')
            ->firstOrFail();

        if (auth()->check() && $donation->user_id && $donation->user_id !== auth()->id()) {
            abort(403);
        }

        return view('frontend.donasi.sukses', compact('donation'));
    }
}
