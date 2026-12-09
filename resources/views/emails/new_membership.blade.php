@php
    // Helper function to format JSON/Array fields safely in email
    $formatArray = function($val, $other = null) {
        if (is_array($val)) {
            $str = implode(', ', $val);
        } elseif (is_string($val)) {
            $json = json_decode($val, true);
            $str = is_array($json) ? implode(', ', $json) : $val;
        } else {
            $str = $val;
        }
        $str = $str ?: '-';
        if ($other) {
            $str .= ' (Lainnya: ' . $other . ')';
        }
        return $str;
    };
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pendaftaran Anggota Baru MPS</title>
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
            max-width: 650px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
        }
        .header {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: #ffffff;
            padding: 30px 20px;
            text-align: center;
        }
        .header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 14px;
            opacity: 0.9;
        }
        .content {
            padding: 30px 25px;
        }
        .intro-text {
            font-size: 15px;
            margin-bottom: 25px;
            color: #4a5568;
        }
        .section-title {
            font-size: 15px;
            font-weight: 700;
            color: #0369a1;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e0f2fe;
            padding-bottom: 6px;
            margin-top: 30px;
            margin-bottom: 15px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .data-table td {
            padding: 8px 12px;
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
        .badge-pending {
            background-color: #fef3c7;
            color: #d97706;
            padding: 2px 8px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .attachment-container {
            display: flex;
            gap: 20px;
            margin-top: 15px;
            margin-bottom: 15px;
        }
        .attachment-card {
            flex: 1;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px;
            background-color: #f8fafc;
            text-align: center;
        }
        .attachment-title {
            font-size: 12px;
            font-weight: bold;
            color: #4a5568;
            margin-bottom: 8px;
        }
        .btn {
            display: inline-block;
            background-color: #0284c7;
            color: #ffffff !important;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            margin-top: 25px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(2, 132, 199, 0.2);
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
            <h2>Pendaftaran Anggota Baru</h2>
            <p>Masyarakat Peduli Sesama (MPS) Indonesia</p>
        </div>
        
        <div class="content">
            <p class="intro-text">
                Halo Admin MPS,<br><br>
                Telah masuk pengajuan pendaftaran anggota baru dari website. Berikut rincian seluruh data yang diinput oleh pendaftar:
            </p>
            
            <!-- SECTION 1: PROFIL PRIBADI -->
            <div class="section-title">I. Profil Pribadi & Identitas</div>
            <table class="data-table">
                <tr>
                    <td class="label">Nama Lengkap</td>
                    <td class="value"><strong>{{ $membership->name }}</strong></td>
                </tr>
                <tr>
                    <td class="label">Nama Panggilan</td>
                    <td class="value">{{ $membership->nickname ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Tempat & Tanggal Lahir</td>
                    <td class="value">{{ $membership->place_of_birth }}, {{ \Carbon\Carbon::parse($membership->dob)->translatedFormat('d F Y') }}</td>
                </tr>
                <tr>
                    <td class="label">Usia</td>
                    <td class="value">{{ $membership->age ? $membership->age . ' Tahun' : '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Agama</td>
                    <td class="value">{{ $membership->religion }}</td>
                </tr>
                <tr>
                    <td class="label">Jenis Kelamin</td>
                    <td class="value">{{ $membership->gender === 'L' ? 'Laki-Laki' : 'Perempuan' }}</td>
                </tr>
                <tr>
                    <td class="label">Status Personal</td>
                    <td class="value">{{ $membership->personal_status ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Golongan Darah</td>
                    <td class="value">{{ $membership->blood_type ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Kewarganegaraan</td>
                    <td class="value">{{ $membership->citizenship }}</td>
                </tr>
                <tr>
                    <td class="label">No. HP / WhatsApp</td>
                    <td class="value"><strong>{{ $membership->phone }}</strong></td>
                </tr>
                <tr>
                    <td class="label">Email</td>
                    <td class="value">{{ $membership->email ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Media Sosial</td>
                    <td class="value">{{ $formatArray($membership->social_media) }}</td>
                </tr>
            </table>

            <!-- SECTION 2: ALAMAT & KELUARGA -->
            <div class="section-title">II. Alamat Domisili & Keluarga</div>
            <table class="data-table">
                <tr>
                    <td class="label">Alamat Domisili</td>
                    <td class="value">
                        {{ $membership->address }}<br>
                        RT/RW {{ $membership->rt_rw }}, Kel. {{ $membership->village }}, Kec. {{ $membership->district }}<br>
                        {{ $membership->city }}, {{ $membership->province }}
                    </td>
                </tr>
                <tr>
                    <td class="label">Lama Tinggal</td>
                    <td class="value">{{ $membership->residence_duration }} Tahun</td>
                </tr>
                <tr>
                    <td class="label">Status Kepemilikan Rumah</td>
                    <td class="value">{{ $membership->residence_status }}</td>
                </tr>
                <tr>
                    <td class="label">Status Pernikahan</td>
                    <td class="value">{{ $membership->marital_status }}</td>
                </tr>
                <tr>
                    <td class="label">Nama Suami / Istri</td>
                    <td class="value">{{ $membership->spouse_name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Pekerjaan Suami / Istri</td>
                    <td class="value">{{ $membership->spouse_occupation ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Jumlah Anak</td>
                    <td class="value">{{ !is_null($membership->children_count) ? $membership->children_count . ' Anak' : '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Jumlah Anggota Keluarga</td>
                    <td class="value">{{ !is_null($membership->family_members_count) ? $membership->family_members_count . ' Orang' : '-' }}</td>
                </tr>
            </table>

            <!-- SECTION 3: PENDIDIKAN & PEKERJAAN -->
            <div class="section-title">III. Pendidikan, Pekerjaan & Keahlian</div>
            <table class="data-table">
                <tr>
                    <td class="label">Pendidikan Terakhir</td>
                    <td class="value">{{ $membership->last_education }}</td>
                </tr>
                <tr>
                    <td class="label">Riwayat Organisasi</td>
                    <td class="value">{{ $formatArray($membership->organizational_history, $membership->organizational_history_other) }}</td>
                </tr>
                <tr>
                    <td class="label">Keahlian / Kompetensi</td>
                    <td class="value">{{ $formatArray($membership->skills, $membership->skills_other) }}</td>
                </tr>
                <tr>
                    <td class="label">Pekerjaan Utama</td>
                    <td class="value">{{ $membership->occupation }}</td>
                </tr>
                <tr>
                    <td class="label">Instansi / Tempat Kerja</td>
                    <td class="value">{{ $membership->workplace ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Jabatan</td>
                    <td class="value">{{ $membership->position ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Lama Bekerja</td>
                    <td class="value">{{ $membership->work_duration ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Penghasilan Per Bulan</td>
                    <td class="value">{{ $membership->monthly_income ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Jumlah Tanggungan</td>
                    <td class="value">{{ !is_null($membership->dependents_count) ? $membership->dependents_count . ' Orang' : '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Kepemilikan Kendaraan</td>
                    <td class="value">{{ $formatArray($membership->vehicles) }}</td>
                </tr>
                <tr>
                    <td class="label">Penerima Bantuan Sosial</td>
                    <td class="value">{{ $formatArray($membership->social_assistance, $membership->social_assistance_other) }}</td>
                </tr>
                <tr>
                    <td class="label">Kondisi Ekonomi</td>
                    <td class="value">{{ $membership->economic_condition }}</td>
                </tr>
            </table>

            <!-- SECTION 4: USAHA / UMKM -->
            <div class="section-title">IV. Riwayat Usaha / UMKM</div>
            <table class="data-table">
                <tr>
                    <td class="label">Memiliki Usaha / UMKM</td>
                    <td class="value"><strong>{{ $membership->has_business }}</strong></td>
                </tr>
                @if ($membership->has_business === 'Ada')
                    <tr>
                        <td class="label">Nama Usaha</td>
                        <td class="value">{{ $membership->business_name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Jenis Usaha</td>
                        <td class="value">{{ $membership->business_type ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Lama Berdiri</td>
                        <td class="value">{{ $membership->business_duration ? $membership->business_duration . ' Tahun' : '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Jumlah Karyawan</td>
                        <td class="value">{{ !is_null($membership->business_employees_count) ? $membership->business_employees_count . ' Orang' : '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Alamat Usaha</td>
                        <td class="value">{{ $membership->business_address ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Produk / Jasa</td>
                        <td class="value">{{ $membership->business_products ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Media Promosi</td>
                        <td class="value">{{ $formatArray($membership->business_promotions, $membership->business_promotions_other) }}</td>
                    </tr>
                    <tr>
                        <td class="label">Legalitas Usaha</td>
                        <td class="value">{{ $formatArray($membership->business_legalities, $membership->business_legalities_other) }}</td>
                    </tr>
                    <tr>
                        <td class="label">Kendala Usaha</td>
                        <td class="value">{{ $membership->business_constraints ?? '-' }}</td>
                    </tr>
                @endif
            </table>

            <!-- SECTION 5: KESEHATAN -->
            <div class="section-title">V. Kesehatan & Kontak Darurat</div>
            <table class="data-table">
                <tr>
                    <td class="label">Riwayat Penyakit</td>
                    <td class="value">{{ $membership->medical_history ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Disabilitas</td>
                    <td class="value">{{ $membership->disability ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Jaminan Kesehatan (BPJS/Lainnya)</td>
                    <td class="value">{{ $membership->has_insurance }}</td>
                </tr>
                <tr>
                    <td class="label">Hubungan Kontak Darurat</td>
                    <td class="value">{{ $membership->emergency_contact_relationship ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">No. Telp Kontak Darurat</td>
                    <td class="value">{{ $membership->emergency_contact_phone ?? '-' }}</td>
                </tr>
            </table>

            <!-- SECTION 6: KEANGGOTAAN & KOMITMEN -->
            <div class="section-title">VI. Pilihan Keanggotaan & Komitmen</div>
            <table class="data-table">
                <tr>
                    <td class="label">Jenis Keanggotaan</td>
                    <td class="value">{{ $formatArray($membership->mpsi_membership_type) }}</td>
                </tr>
                <tr>
                    <td class="label">Donasi Bulanan</td>
                    <td class="value">{{ $formatArray($membership->monthly_donation_amount, $membership->monthly_donation_amount_other) }}</td>
                </tr>
                <tr>
                    <td class="label">Program Tabungan MPSI</td>
                    <td class="value">{{ $formatArray($membership->mpsi_savings_program, $membership->mpsi_savings_program_other) }}</td>
                </tr>
                <tr>
                    <td class="label">Program yang Diharapkan</td>
                    <td class="value">{{ $membership->expected_program ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Saran / Masukan</td>
                    <td class="value">{{ $membership->suggestions ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Menjadi Pengurus MPSI</td>
                    <td class="value">{{ $membership->ready_to_be_board ?? '-' }}{{ $membership->board_position_interest ? ' (Posisi: ' . $membership->board_position_interest . ')' : '' }}</td>
                </tr>
                <tr>
                    <td class="label">Menjadi Panitia Kegiatan</td>
                    <td class="value">{{ $membership->ready_to_be_committee ?? '-' }}{{ $membership->committee_position_interest ? ' (Posisi: ' . $membership->committee_position_interest . ')' : '' }}</td>
                </tr>
                <tr>
                    <td class="label">Tanggal Pernyataan</td>
                    <td class="value">{{ $membership->statement_date ? \Carbon\Carbon::parse($membership->statement_date)->translatedFormat('d F Y') : '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Status Verifikasi</td>
                    <td class="value"><span class="badge-pending">Menunggu Verifikasi</span></td>
                </tr>
            </table>

            <!-- SECTION 7: LAMPIRAN -->
            <div class="section-title">VII. Lampiran Dokumen</div>
            <div class="attachment-container">
                <!-- Pas Foto -->
                <div class="attachment-card">
                    <div class="attachment-title">Pas Foto 3x4</div>
                    @if ($membership->photo)
                        <img src="{{ url('uploads/' . $membership->photo) }}" alt="Pas Foto" style="max-width: 120px; max-height: 160px; object-fit: cover; border-radius: 4px; border: 1px solid #cbd5e0; margin: 0 auto 8px auto; display: block;">
                        <a href="{{ url('uploads/' . $membership->photo) }}" target="_blank" style="font-size: 11px; color: #0284c7; text-decoration: underline; font-weight: 600;">Buka Foto Asli</a>
                    @else
                        <span style="font-size: 13px; color: #a0aec0;">Tidak ada foto</span>
                    @endif
                </div>

                <!-- Tanda Tangan -->
                <div class="attachment-card">
                    <div class="attachment-title">Tanda Tangan Digital</div>
                    @if ($membership->signature)
                        <img src="{{ $membership->signature }}" alt="Tanda Tangan" style="max-width: 150px; max-height: 100px; object-fit: contain; background-color: #ffffff; padding: 4px; border-radius: 4px; border: 1px solid #cbd5e0; margin: 0 auto 8px auto; display: block;">
                        <span style="font-size: 11px; color: #718096; font-weight: 600;">Ditandatangani secara digital</span>
                    @else
                        <span style="font-size: 13px; color: #a0aec0;">Tidak ada tanda tangan</span>
                    @endif
                </div>
            </div>

            <p style="text-align: center;">
                <a href="{{ url('/admin/memberships') }}" class="btn">Buka Halaman Verifikasi Admin</a>
            </p>
        </div>
        
        <div class="footer">
            <p>Email ini dikirim otomatis oleh sistem website MPS Indonesia.</p>
            <p>&copy; {{ date('Y') }} MPS Indonesia. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
