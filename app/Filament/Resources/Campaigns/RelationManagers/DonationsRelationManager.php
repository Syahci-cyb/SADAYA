<?php

namespace App\Filament\Resources\Campaigns\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DonationsRelationManager extends RelationManager
{
    protected static string $relationship = 'donations';
    
    protected static ?string $title = 'Riwayat Transaksi (Donasi)';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Donatur (Kosongkan jika tamu)')
                    ->relationship('user', 'name')
                    ->searchable(),
                Select::make('category_id')
                    ->label('Kategori (Opsional)')
                    ->relationship('category', 'name')
                    ->searchable(),
                TextInput::make('amount')
                    ->label('Nominal (Rp)')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
                TextInput::make('payment_method')
                    ->label('Metode Pembayaran'),
                Select::make('payment_status')
                    ->label('Status Pembayaran')
                    ->options([
                        'pending' => 'Pending (Belum Dibayar)',
                        'paid' => 'Paid (Sudah Dibayar)',
                        'failed' => 'Failed (Gagal)'
                    ])
                    ->default('pending')
                    ->required(),
                Toggle::make('is_anonymous')
                    ->label('Sembunyikan Nama (Hamba Allah)')
                    ->default(false),
                Textarea::make('message')
                    ->label('Pesan / Doa')
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('amount')
            ->columns([
                TextColumn::make('user.name')
                    ->label('Donatur')
                    ->default('Tamu / Hamba Allah')
                    ->searchable(),
                TextColumn::make('amount')
                    ->label('Nominal')
                    ->numeric()
                    ->money('idr')
                    ->sortable(),
                TextColumn::make('platform_fee')
                    ->label('Biaya Platform')
                    ->numeric()
                    ->money('idr')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('payment_method')
                    ->label('Metode Pembayaran')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'btn_syariah' => 'BTN Syariah',
                        'jateng_syariah' => 'Jateng Syariah',
                        'bri' => 'BRI',
                        'bsi' => 'BSI',
                        'qris' => 'QRIS',
                        default => $state,
                    })
                    ->searchable(),
                TextColumn::make('payment_status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'paid' => 'success',
                        'failed' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'Menunggu Validasi',
                        'paid' => 'Tervalidasi',
                        'failed' => 'Ditolak',
                        default => $state,
                    }),
                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah Donasi Manual'),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                //
            ])
            ->defaultSort('created_at', 'desc');
    }
}
