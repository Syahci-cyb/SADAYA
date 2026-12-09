<?php
 
namespace App\Filament\Resources\Memberships\Schemas;
 
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class MembershipForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Akun & Status Persetujuan')
                    ->columns(2)
                    ->schema([
                        Select::make('user_id')
                            ->label('Pengguna Terdaftar (User)')
                            ->relationship(
                                'user', 
                                'name',
                                modifyQueryUsing: fn (\Illuminate\Database\Eloquent\Builder $query) => $query->where('role', '!=', 'member')
                            ),
                        Select::make('status')
                            ->label('Status Persetujuan')
                            ->options([
                                'pending' => 'Pending (Menunggu)',
                                'approved' => 'Approved (Disetujui)',
                                'rejected' => 'Rejected (Ditolak)',
                            ])
                            ->default('pending')
                            ->required(),
                    ]),

                Section::make('I. Data Pribadi & Identitas')
                    ->columns(3)
                    ->schema([
                        TextInput::make('first_name')
                            ->label('Nama Depan')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('last_name')
                            ->label('Nama Belakang')
                            ->maxLength(255),
                        TextInput::make('nickname')
                            ->label('Nama Panggilan')
                            ->maxLength(255),
                        TextInput::make('place_of_birth')
                            ->label('Tempat Lahir')
                            ->required()
                            ->maxLength(255),
                        DatePicker::make('dob')
                            ->label('Tanggal Lahir')
                            ->required(),
                        TextInput::make('age')
                            ->label('Usia')
                            ->numeric()
                            ->maxLength(255),
                        Select::make('religion')
                            ->label('Agama')
                            ->options([
                                'Islam' => 'Islam',
                                'Kristen' => 'Kristen',
                                'Hindu' => 'Hindu',
                                'Budha' => 'Budha',
                                'Khonghucu' => 'Khonghucu',
                                'Lainnya' => 'Lainnya',
                            ])
                            ->required(),
                        Select::make('gender')
                            ->label('Jenis Kelamin')
                            ->options(['L' => 'Laki-laki', 'P' => 'Perempuan'])
                            ->required(),
                        Select::make('personal_status')
                            ->label('Status Keanggotaan Personal')
                            ->options([
                                'Janda' => 'Janda',
                                'Duda' => 'Duda',
                                'Bersuami/Beristri' => 'Bersuami/Beristri',
                            ]),
                        Select::make('blood_type')
                            ->label('Golongan Darah')
                            ->options([
                                'A' => 'A',
                                'B' => 'B',
                                'AB' => 'AB',
                                'O' => 'O',
                                'Tidak Tahu' => 'Tidak Tahu',
                            ]),
                        Select::make('citizenship')
                            ->label('Kewarganegaraan')
                            ->options([
                                'WNI' => 'WNI',
                                'WNA' => 'WNA',
                            ])
                            ->required(),
                        TextInput::make('phone')
                            ->label('Nomor HP / WhatsApp')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->maxLength(255)
                            ->columnSpan(2),
                        CheckboxList::make('social_media')
                            ->label('Media Sosial yang Dimiliki')
                            ->options([
                                'Facebook' => 'Facebook',
                                'Instagram' => 'Instagram',
                                'Tiktok' => 'Tiktok',
                                'Youtube' => 'Youtube',
                                'Threads' => 'Threads',
                            ])
                            ->columns(5)
                            ->columnSpanFull(),
                    ]),

                Section::make('II. Alamat Domisili Sekarang & Status Keluarga')
                    ->columns(3)
                    ->schema([
                        Textarea::make('address')
                            ->label('Alamat Lengkap')
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('rt_rw')
                            ->label('RT/RW')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('village')
                            ->label('Kelurahan / Desa')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('district')
                            ->label('Kecamatan')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('city')
                            ->label('Kabupaten / Kota')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('province')
                            ->label('Provinsi')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('residence_duration')
                            ->label('Lama Tinggal (Tahun)')
                            ->numeric()
                            ->required(),
                        Select::make('residence_status')
                            ->label('Status Tempat Tinggal')
                            ->options([
                                'Milik Sendiri' => 'Milik Sendiri',
                                'Kontrak' => 'Kontrak',
                                'Kos' => 'Kos',
                                'Ikut dengan orangtua/saudara' => 'Ikut dengan orangtua/saudara',
                                'Rumah Dinas' => 'Rumah Dinas',
                            ])
                            ->required(),
                        Select::make('marital_status')
                            ->label('Status Pernikahan')
                            ->options([
                                'Belum Menikah' => 'Belum Menikah',
                                'Menikah' => 'Menikah',
                                'Cerai Mati' => 'Cerai Mati',
                                'Cerai Hidup' => 'Cerai Hidup',
                            ])
                            ->required(),
                        TextInput::make('spouse_name')
                            ->label('Nama Suami/Istri')
                            ->maxLength(255),
                        TextInput::make('spouse_occupation')
                            ->label('Pekerjaan Suami/Istri')
                            ->maxLength(255),
                        TextInput::make('children_count')
                            ->label('Jumlah Tanggungan Anak')
                            ->numeric(),
                        TextInput::make('family_members_count')
                            ->label('Jumlah Anggota Keluarga')
                            ->numeric()
                            ->columnSpan(2),
                    ]),

                Section::make('III. Pendidikan, Organisasi, Keahlian & Pekerjaan')
                    ->columns(2)
                    ->schema([
                        Select::make('last_education')
                            ->label('Pendidikan Terakhir')
                            ->options([
                                'SD/MI' => 'SD/MI',
                                'SMP/MTs' => 'SMP/MTs',
                                'SMA/SMK/MA' => 'SMA/SMK/MA',
                                'D3' => 'D3',
                                'S1' => 'S1',
                                'S2' => 'S2',
                                'S3' => 'S3',
                            ])
                            ->required(),
                        CheckboxList::make('organizational_history')
                            ->label('Riwayat Organisasi/Komunitas')
                            ->options([
                                'DPP MPSI' => 'DPP MPSI',
                                'DPD/KORWIL MPSI' => 'DPD/KORWIL MPSI',
                                'GEMASPI ( Gerakan Wanita MPSI )' => 'GEMASPI ( Gerakan Wanita MPSI )',
                                'GAWAPSI ( Gerakan Muda MPSI )' => 'GAWAPSI ( Gerakan Muda MPSI )',
                            ])
                            ->required()
                            ->columns(2),
                        TextInput::make('organizational_history_other')
                            ->label('Organisasi/Komunitas Lainnya')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        CheckboxList::make('skills')
                            ->label('Keahlian / Kompetensi')
                            ->options([
                                'Petani/Peternak' => 'Petani/Peternak',
                                'Olahraga' => 'Olahraga',
                                'Konten Kreator' => 'Konten Kreator',
                                'Pendidikan' => 'Pendidikan',
                                'Public Speaking' => 'Public Speaking',
                                'Teknologi Informasi' => 'Teknologi Informasi',
                                'Administrasi' => 'Administrasi',
                                'Wirausaha' => 'Wirausaha',
                                'Seni dan Kerajinan' => 'Seni dan Kerajinan',
                            ])
                            ->columns(3)
                            ->columnSpanFull(),
                        TextInput::make('skills_other')
                            ->label('Keahlian Lainnya')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('occupation')
                            ->label('Pekerjaan Utama')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('workplace')
                            ->label('Nama Instansi / Tempat Kerja')
                            ->maxLength(255),
                        TextInput::make('position')
                            ->label('Jabatan')
                            ->maxLength(255),
                        TextInput::make('work_duration')
                            ->label('Lama Bekerja')
                            ->maxLength(255),
                        Select::make('monthly_income')
                            ->label('Penghasilan Per Bulan')
                            ->options([
                                '< Rp1.000.000' => '< Rp1.000.000',
                                'Rp1–3 Juta' => 'Rp1–3 Juta',
                                'Rp3–5 Juta' => 'Rp3–5 Juta',
                                '> Rp5 Juta' => '> Rp5 Juta',
                            ]),
                        TextInput::make('dependents_count')
                            ->label('Jumlah Tanggungan Keluarga')
                            ->numeric(),
                        CheckboxList::make('vehicles')
                            ->label('Kepemilikan Kendaraan')
                            ->options([
                                'Motor' => 'Motor',
                                'Mobil' => 'Mobil',
                                'Sepeda/motor listrik' => 'Sepeda/motor listrik',
                                'Sepeda gunung/ontel' => 'Sepeda gunung/ontel',
                            ])
                            ->columns(4)
                            ->columnSpanFull(),
                        CheckboxList::make('social_assistance')
                            ->label('Bantuan Sosial Pemerintah')
                            ->options([
                                'PKH' => 'PKH',
                                'KIP' => 'KIP',
                                'BLT (BPNT) / Kartu Sembako (PIP) & KIP Kuliah' => 'BLT (BPNT) / Kartu Sembako (PIP) & KIP Kuliah',
                                'Tidak Pernah' => 'Tidak Pernah',
                            ])
                            ->columns(2)
                            ->columnSpanFull(),
                        TextInput::make('social_assistance_other')
                            ->label('Bansos Lainnya')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Select::make('economic_condition')
                            ->label('Kondisi Ekonomi')
                            ->options([
                                'Sangat Mampu' => 'Sangat Mampu',
                                'Mampu' => 'Mampu',
                                'Cukup' => 'Cukup',
                                'Tidak Mampu' => 'Tidak Mampu',
                            ])
                            ->required()
                            ->columnSpanFull(),
                    ]),

                Section::make('IV. Kepemilikan Usaha / UMKM')
                    ->columns(2)
                    ->schema([
                        Select::make('has_business')
                            ->label('Kepemilikan Usaha')
                            ->options([
                                'Ada' => 'Ada',
                                'Tidak' => 'Tidak',
                            ])
                            ->required(),
                        TextInput::make('business_name')
                            ->label('Nama Usaha/UMKM')
                            ->maxLength(255),
                        TextInput::make('business_type')
                            ->label('Jenis Usaha')
                            ->maxLength(255),
                        TextInput::make('business_duration')
                            ->label('Berapa Lama (Tahun)')
                            ->numeric(),
                        Textarea::make('business_address')
                            ->label('Alamat Usaha')
                            ->columnSpanFull(),
                        Textarea::make('business_products')
                            ->label('Produk/Jasa yang Dijual')
                            ->columnSpanFull(),
                        TextInput::make('business_employees_count')
                            ->label('Jumlah Karyawan')
                            ->numeric(),
                        CheckboxList::make('business_promotions')
                            ->label('Media Promosi')
                            ->options([
                                'WhatsApp' => 'WhatsApp',
                                'Facebook' => 'Facebook',
                                'Instagram' => 'Instagram',
                                'Tiktok' => 'Tiktok',
                                'Marketplace' => 'Marketplace',
                            ])
                            ->columns(5)
                            ->columnSpanFull(),
                        TextInput::make('business_promotions_other')
                            ->label('Media Promosi Lainnya')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        CheckboxList::make('business_legalities')
                            ->label('Legalitas Usaha')
                            ->options([
                                'NIB' => 'NIB',
                                'PIRT' => 'PIRT',
                                'Sertifikat Halal' => 'Sertifikat Halal',
                                'Belum Ada' => 'Belum Ada',
                            ])
                            ->columns(4)
                            ->columnSpanFull(),
                        TextInput::make('business_legalities_other')
                            ->label('Legalitas Usaha Lainnya')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Textarea::make('business_constraints')
                            ->label('Kendala Usaha')
                            ->columnSpanFull(),
                    ]),

                Section::make('V. Kesehatan & Kontak Darurat')
                    ->columns(2)
                    ->schema([
                        Textarea::make('medical_history')
                            ->label('Riwayat Penyakit')
                            ->columnSpanFull(),
                        Textarea::make('disability')
                            ->label('Disabilitas')
                            ->columnSpanFull(),
                        Select::make('has_insurance')
                            ->label('BPJS / Asuransi')
                            ->options([
                                'Ada' => 'Ada',
                                'Tidak' => 'Tidak',
                            ])
                            ->required(),
                        TextInput::make('emergency_contact_phone')
                            ->label('No Kontak Darurat')
                            ->maxLength(255),
                        TextInput::make('emergency_contact_relationship')
                            ->label('Hubungan dengan Kontak Darurat')
                            ->maxLength(255)
                            ->columnSpan(2),
                    ]),

                Section::make('VI. Keanggotaan MPSI & Komitmen')
                    ->columns(2)
                    ->schema([
                        CheckboxList::make('mpsi_membership_type')
                            ->label('Pilihan Keanggotaan MPSI')
                            ->options([
                                'ANGGOTA MEMBER ( Siap Menjadi Donatur Tetap Min. 10k/bln, Mendapatkan KTA MPSI & Mendapatkan manfaat/benefit di setiap kegiatan MPSI )' => 'ANGGOTA MEMBER',
                                'ANGGOTA BIASA ( Donatur insidental / bukan donator dan tidak mendapatkan KTA MPSI )' => 'ANGGOTA BIASA',
                                'ANGGOTA SOSMED ( Hanya terdaftar di sosial medianya MPSI )' => 'ANGGOTA SOSMED',
                                'RELAWAN ( Siap menjadi Petugas UPZIS = Unit Pengelola Zakat, Infaq & Sodakoh ) MPSI dan mendapatkan uang transport/hak amil' => 'RELAWAN',
                            ])
                            ->required()
                            ->columns(2)
                            ->columnSpanFull(),
                        CheckboxList::make('monthly_donation_amount')
                            ->label('Donasi Tetap Bulanan (Anggota Member)')
                            ->options([
                                'Rp.10.000,-' => 'Rp.10.000,-',
                                'Rp.20.000,-' => 'Rp.20.000,-',
                                'Rp.30.000,-' => 'Rp.30.000,-',
                                'Rp.50.000,-' => 'Rp.50.000,-',
                                'Rp.100.000,-' => 'Rp.100.000,-',
                            ])
                            ->columns(5)
                            ->columnSpanFull(),
                        TextInput::make('monthly_donation_amount_other')
                            ->label('Nominal Donasi Lainnya')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        CheckboxList::make('mpsi_savings_program')
                            ->label('Program Tabungan Anggota MPSI')
                            ->options([
                                'Tabungan Family Ghatering' => 'Tabungan Family Ghatering',
                                'Tabungan Umroh' => 'Tabungan Umroh',
                                'Tabungan Haji Plus' => 'Tabungan Haji Plus',
                                'Investasi Modal Usaha Riil MPSI' => 'Investasi Modal Usaha Riil MPSI',
                                'Tidak Ikut Program Menabung' => 'Tidak Ikut Program Menabung',
                            ])
                            ->columns(2)
                            ->columnSpanFull(),
                        TextInput::make('mpsi_savings_program_other')
                            ->label('Program Tabungan Lainnya')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Textarea::make('expected_program')
                            ->label('Program/Kegiatan yang Diharapkan di MPSI')
                            ->columnSpanFull(),
                        Textarea::make('suggestions')
                            ->label('Saran/Masukan untuk Pengembangan MPSI')
                            ->columnSpanFull(),
                        Select::make('ready_to_be_board')
                            ->label('Kesediaan Menjadi Pengurus MPSI')
                            ->options([
                                'Bersedia' => 'Bersedia',
                                'Tidak Bersedia' => 'Tidak Bersedia',
                            ]),
                        Select::make('board_position_interest')
                            ->label('Posisi Kepengurusan yang diminati')
                            ->options([
                                'Ketua Umum/Korwil' => 'Ketua Umum/Korwil',
                                'Wakil Ketua' => 'Wakil Ketua',
                                'Bendahara' => 'Bendahara',
                                'Sekretaris' => 'Sekretaris',
                                'Ketua Bidang Sosial Kemanusiaan' => 'Ketua Bidang Sosial Kemanusiaan',
                                'Ketua Bidang Ekonomi' => 'Ketua Bidang Ekonomi',
                                'Ketua Bidang Pendidikan & Pelatihan' => 'Ketua Bidang Pendidikan & Pelatihan',
                                'Ketua Bidang Keagamaan' => 'Ketua Bidang Keagamaan',
                                'Ketua Bidang Seni & Olahraga' => 'Ketua Bidang Seni & Olahraga',
                                'Ketua Bidang Media & Informasi' => 'Ketua Bidang Media & Informasi',
                                'Ketua Bidang Keanggotaan' => 'Ketua Bidang Keanggotaan',
                                'Anggota Bidang' => 'Anggota Bidang',
                            ]),
                        Select::make('ready_to_be_committee')
                            ->label('Kesediaan Menjadi Panitia Kegiatan')
                            ->options([
                                'Bersedia' => 'Bersedia',
                                'Tidak Bersedia' => 'Tidak Bersedia',
                            ]),
                        Select::make('committee_position_interest')
                            ->label('Posisi Kepanitiaan yang diminati')
                            ->options([
                                'Ketua Panitia' => 'Ketua Panitia',
                                'Wakil Ketua' => 'Wakil Ketua',
                                'Bendahara' => 'Bendahara',
                                'Sekretaris' => 'Sekretaris',
                                'Koordinator Seksi' => 'Koordinator Seksi',
                                'Anggota seksi' => 'Anggota seksi',
                            ]),
                    ]),

                Section::make('Foto & Tanda Tangan')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('photo')
                            ->label('Pas Foto 3x4')
                            ->image()
                            ->disk('uploads')
                            ->directory('membership_photos')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->imageResizeTargetWidth(400)
                            ->required()
                            ->columnSpanFull(),
                        DatePicker::make('statement_date')
                            ->label('Tanggal Pernyataan')
                            ->required(),
                        Placeholder::make('signature_preview')
                            ->label('Tanda Tangan Pendaftar')
                            ->content(fn ($record) => $record && $record->signature ? new HtmlString('<img src="' . $record->signature . '" class="max-h-32 bg-white border rounded p-1">') : 'Tidak ada tanda tangan'),
                    ]),
            ]);
    }
}
