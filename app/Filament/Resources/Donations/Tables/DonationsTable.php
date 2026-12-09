<?php

namespace App\Filament\Resources\Donations\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use App\Models\Donation;

class DonationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('donor_name')
                    ->label('Donatur')
                    ->default('Anonim (Hamba Allah)')
                    ->searchable(),
                TextColumn::make('donor_phone')
                    ->label('Telepon')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('campaign.title')
                    ->label('Program')
                    ->limit(30)
                    ->searchable(),
                TextColumn::make('amount')
                    ->label('Nominal')
                    ->numeric()
                    ->money('idr')
                    ->sortable(),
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
                ImageColumn::make('bukti_transfer')
                    ->label('Bukti')
                    ->disk('uploads')
                    ->size(48)
                    ->url(fn ($state) => filled($state) ? asset('uploads/' . $state) : null)
                    ->openUrlInNewTab(),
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
                SelectFilter::make('payment_status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Menunggu Validasi',
                        'paid' => 'Tervalidasi',
                        'failed' => 'Ditolak',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
