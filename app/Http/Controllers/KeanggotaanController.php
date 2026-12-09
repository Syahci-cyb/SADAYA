<?php

namespace App\Http\Controllers;

use App\Mail\NewMembershipMail;
use App\Models\Membership;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * KeanggotaanController
 * ---------------------
 * Model  : App\Models\Membership
 * Views  : resources/views/frontend/keanggotaan/daftar.blade.php
 * Routes : GET  /keanggotaan/daftar (frontend.memberships.create)
 *          POST /keanggotaan/daftar (frontend.memberships.store)
 *
 * Alur   : Form pendaftaran relawan/anggota -> simpan status 'pending'
 *          -> kirim email notifikasi admin -> redirect dashboard/home.
 *          Validasi & persetujuan dilakukan admin di Filament
 *          (MembershipResource). Saat disetujui, role user berubah jadi 'member'.
 */
class KeanggotaanController extends Controller
{
    public function create(Request $request)
    {
        // Jika sudah daftar, redirect ke dashboard
        if ($request->user() && $request->user()->membership) {
            return redirect()->route('dashboard')->with('status', 'Anda sudah terdaftar sebagai anggota atau dalam proses verifikasi.');
        }

        return view('frontend.keanggotaan.daftar');
    }

    public function store(Request $request)
    {
        $user = $request->user();

        // Cegah pendaftaran ganda
        if ($user && $user->membership) {
            return redirect()->route('dashboard');
        }

        $validated = $request->validate([
            // Profil pendaftar
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'nickname' => ['nullable', 'string', 'max:255'],
            'place_of_birth' => ['required', 'string', 'max:255'],
            'dob' => ['required', 'date', 'before:today'],
            'age' => ['nullable', 'integer', 'min:0', 'max:120'],
            'religion' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'in:L,P'],
            'personal_status' => ['nullable', 'string', 'max:255'],
            'blood_type' => ['nullable', 'string', 'max:10'],
            'citizenship' => ['required', 'in:WNI,WNA'],
            'phone' => ['required', 'string', 'max:50'],
            'social_media' => ['nullable', 'array'],
            'email' => ['nullable', 'email', 'max:255'],

            // Riwayat
            'last_education' => ['required', 'string', 'max:255'],
            'organizational_history' => ['required', 'array'],
            'organizational_history_other' => ['nullable', 'string', 'max:255'],

            // Status Keluarga
            'marital_status' => ['required', 'string', 'max:255'],
            'spouse_name' => ['nullable', 'string', 'max:255'],
            'spouse_occupation' => ['nullable', 'string', 'max:255'],
            'children_count' => ['nullable', 'integer', 'min:0'],
            'family_members_count' => ['nullable', 'integer', 'min:0'],

            // Alamat
            'address' => ['required', 'string', 'max:1000'],
            'rt_rw' => ['required', 'string', 'max:50'],
            'village' => ['required', 'string', 'max:255'],
            'district' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'province' => ['required', 'string', 'max:255'],
            'residence_duration' => ['required', 'integer', 'min:0'],
            'residence_status' => ['required', 'string', 'max:255'],

            // Keahlian
            'skills' => ['nullable', 'array'],
            'skills_other' => ['nullable', 'string', 'max:255'],
            'occupation' => ['required', 'string', 'max:255'],
            'workplace' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'work_duration' => ['nullable', 'string', 'max:255'],
            'monthly_income' => ['nullable', 'string', 'max:255'],
            'dependents_count' => ['nullable', 'integer', 'min:0'],
            'vehicles' => ['nullable', 'array'],
            'social_assistance' => ['nullable', 'array'],
            'social_assistance_other' => ['nullable', 'string', 'max:255'],
            'economic_condition' => ['required', 'string', 'max:255'],

            // Usaha
            'has_business' => ['required', 'in:Ada,Tidak'],
            'business_name' => ['nullable', 'string', 'max:255'],
            'business_type' => ['nullable', 'string', 'max:255'],
            'business_duration' => ['nullable', 'integer', 'min:0'],
            'business_address' => ['nullable', 'string', 'max:500'],
            'business_products' => ['nullable', 'string', 'max:500'],
            'business_employees_count' => ['nullable', 'integer', 'min:0'],
            'business_promotions' => ['nullable', 'array'],
            'business_promotions_other' => ['nullable', 'string', 'max:255'],
            'business_legalities' => ['nullable', 'array'],
            'business_legalities_other' => ['nullable', 'string', 'max:255'],
            'business_constraints' => ['nullable', 'string', 'max:1000'],

            // Kesehatan
            'medical_history' => ['nullable', 'string', 'max:1000'],
            'disability' => ['nullable', 'string', 'max:1000'],
            'has_insurance' => ['required', 'in:Ada,Tidak'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:50'],
            'emergency_contact_relationship' => ['nullable', 'string', 'max:255'],

            // Keanggotaan & Komitmen
            'mpsi_membership_type' => ['required', 'array'],
            'monthly_donation_amount' => ['nullable', 'array'],
            'monthly_donation_amount_other' => ['nullable', 'string', 'max:255'],
            'mpsi_savings_program' => ['nullable', 'array'],
            'mpsi_savings_program_other' => ['nullable', 'string', 'max:255'],
            'expected_program' => ['nullable', 'string', 'max:1000'],
            'suggestions' => ['nullable', 'string', 'max:1000'],
            'ready_to_be_board' => ['nullable', 'string', 'max:255'],
            'board_position_interest' => ['nullable', 'string', 'max:255'],
            'ready_to_be_committee' => ['nullable', 'string', 'max:255'],
            'committee_position_interest' => ['nullable', 'string', 'max:255'],
            'photo' => ['required', 'image', 'max:5120'], // Max 5MB
            'statement_accepted' => ['required', 'array', 'min:8'], // must check all 8 items
            'statement_date' => ['required', 'date'],
            'signature' => ['required', 'string'],
        ]);

        $data = $validated;
        $data['name'] = trim(($validated['first_name'] ?? '').' '.($validated['last_name'] ?? ''));
        $data['statement_accepted'] = true; // validation ensures they checked all 8

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('membership_photos', 'uploads');
        }

        $membership = new Membership($data);
        $membership->user_id = $user?->id;
        $membership->status = 'pending';
        $membership->save();

        // Kirim email pemberitahuan pendaftaran baru ke admin MPS
        try {
            Mail::to('mpsi260325@gmail.com')->send(new NewMembershipMail($membership));
        } catch (\Exception $e) {
            Log::error('Gagal mengirim email pendaftaran baru ke admin: '.$e->getMessage());
        }

        if ($user) {
            return redirect()->route('dashboard')->with('success', 'Pendaftaran anggota MPS berhasil diajukan! Tim kami akan meninjau pendaftaran Anda.');
        }

        return redirect()->route('home')->with('success', 'Pendaftaran anggota MPS berhasil diajukan! Tim kami akan menghubungi Anda via WhatsApp.');
    }
}
