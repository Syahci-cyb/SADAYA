<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Pengguna')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required(),
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true),
                        TextInput::make('phone_number')
                            ->label('Nomor WhatsApp')
                            ->tel(),
                        Select::make('role')
                            ->label('Hak Akses (Role)')
                            ->options(fn (string $operation): array => $operation === 'create' ? [
                                'admin' => 'Admin',
                                'user' => 'Pengguna Biasa / Donatur',
                            ] : [
                                'admin' => 'Admin',
                                'member' => 'Anggota (Member)',
                                'user' => 'Pengguna Biasa / Donatur',
                            ])
                            ->default('user')
                            ->required(),
                        TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $operation): bool => $operation === 'create'),
                    ])->columns(2)
            ]);
    }
}
