<?php

namespace App\Filament\Resources\Donations\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DonationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Donatur')
                    ->schema([
                        TextInput::make('donor_name')
                            ->label('Nama Donatur')
                            ->disabled(),
                        TextInput::make('donor_email')
                            ->label('Email Donatur')
                            ->disabled(),
                        TextInput::make('donor_phone')
                            ->label('No. Telepon Donatur')
                            ->disabled(),
                    ])->columns(3),

                Section::make('Informasi Donasi')
                    ->schema([
                        Select::make('user_id')
                            ->label('Akun User (Kosong jika tamu)')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->disabled(),
                        Select::make('campaign_id')
                            ->label('Program Donasi (Campaign)')
                            ->relationship('campaign', 'title')
                            ->searchable()
                            ->disabled(),
                        Select::make('category_id')
                            ->label('Kategori')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->disabled(),
                        TextInput::make('amount')
                            ->label('Nominal (Rp)')
                            ->required()
                            ->numeric()
                            ->prefix('Rp')
                            ->disabled(),
                        TextInput::make('payment_method')
                            ->label('Metode Pembayaran')
                            ->disabled(),
                    ])->columns(2),

                Section::make('Bukti Transfer & Status')
                    ->schema([
                        FileUpload::make('bukti_transfer')
                            ->label('Bukti Transfer')
                            ->disk('uploads')
                            ->directory('bukti_transfer')
                            ->image()
                            ->maxSize(5120)
                            ->disabled()
                            ->columnSpanFull(),
                        Select::make('payment_status')
                            ->label('Status Verifikasi')
                            ->options([
                                'pending' => 'Menunggu Validasi',
                                'paid' => 'Tervalidasi',
                                'failed' => 'Ditolak',
                            ])
                            ->default('pending')
                            ->required(),
                        Toggle::make('is_anonymous')
                            ->label('Donasi Anonim')
                            ->disabled(),
                        Textarea::make('message')
                            ->label('Pesan / Doa')
                            ->columnSpanFull()
                            ->disabled(),
                    ])->columns(2),
            ]);
    }
}
