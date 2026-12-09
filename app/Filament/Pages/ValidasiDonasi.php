<?php

namespace App\Filament\Pages;

use App\Jobs\SendTelegramNotification;
use App\Models\Donation;
use BackedEnum;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Filament\Tables\Concerns\InteractsWithTable;

class ValidasiDonasi extends Page implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-check-badge';

    protected static string|\UnitEnum|null $navigationGroup = 'Program Donasi';

    protected static ?string $navigationLabel = 'Validasi Donasi';

    protected static ?string $title = 'Validasi Donasi';

    protected string $view = 'filament.pages.validasi-donasi';

    protected static ?int $navigationSort = 1;

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            EmbeddedTable::make(),
        ]);
    }

    public function getTable(): Table
    {
        return Table::make($this)
            ->query(
                Donation::with('campaign')
                    ->where('payment_status', 'pending')
                    ->orderBy('created_at', 'desc')
            )
            ->columns([
                TextColumn::make('donor_name')
                    ->label('Donatur')
                    ->default('Anonim (Hamba Allah)')
                    ->searchable()
                    ->limit(25),
                TextColumn::make('donor_phone')
                    ->label('Telepon')
                    ->searchable(),
                TextColumn::make('campaign.title')
                    ->label('Program')
                    ->limit(25)
                    ->searchable(),
                TextColumn::make('amount')
                    ->label('Nominal')
                    ->numeric()
                    ->money('idr')
                    ->sortable(),
                TextColumn::make('payment_method')
                    ->label('Metode')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'btn_syariah' => 'BTN Syariah',
                        'jateng_syariah' => 'Jateng Syariah',
                        'bri' => 'BRI',
                        'bsi' => 'BSI',
                        'qris' => 'QRIS',
                        default => $state,
                    }),
                ImageColumn::make('bukti_transfer')
                    ->label('Bukti')
                    ->disk('uploads')
                    ->size(48)
                    ->url(fn ($state) => filled($state) ? asset('uploads/' . $state) : null)
                    ->openUrlInNewTab(),
                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->recordActions([
                \Filament\Actions\Action::make('validasi')
                    ->label('Validasi')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Validasi Donasi')
                    ->modalDescription(fn (Donation $record): string =>
                        'Pastikan data transfer untuk donasi dari "' . ($record->donor_name ?? 'Anonim') . '" sebesar Rp ' . number_format($record->amount, 0, ',', '.') . ' sudah benar.'
                    )
                    ->action(function (Donation $record): void {
                        $record->update([
                            'payment_status' => 'paid',
                            'paid_at' => now(),
                            'verified_at' => now(),
                            'verified_by' => auth()->id(),
                        ]);

                        $donorName = $record->donor_name ?? 'Anonim';
                        $amount = number_format($record->amount, 0, ',', '.');
                        $program = $record->campaign?->title ?? '-';

                        SendTelegramNotification::dispatch(
                            "✅ <b>DONASI TERVERIFIKASI</b>\n\n"
                            . "👤 Donatur: <b>{$donorName}</b>\n"
                            . "💰 Nominal: Rp {$amount}\n"
                            . "📋 Program: {$program}\n"
                            . "⏰ Tervalidasi: " . now()->format('d M Y, H:i') . "\n\n"
                            . "✅ Donasi telah berhasil divalidasi."
                        );

                        Notification::make()
                            ->title('Donasi Tervalidasi')
                            ->body('Donasi dari ' . $donorName . ' sebesar Rp ' . $amount . ' berhasil divalidasi.')
                            ->success()
                            ->send();
                    }),
                \Filament\Actions\Action::make('tolak')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Tolak Donasi')
                    ->modalDescription(fn (Donation $record): string =>
                        'Tolak donasi dari "' . ($record->donor_name ?? 'Anonim') . '" sebesar Rp ' . number_format($record->amount, 0, ',', '.') . '?'
                    )
                    ->action(function (Donation $record): void {
                        $record->update([
                            'payment_status' => 'failed',
                            'verified_at' => now(),
                            'verified_by' => auth()->id(),
                        ]);

                        $donorName = $record->donor_name ?? 'Anonim';
                        $amount = number_format($record->amount, 0, ',', '.');
                        $program = $record->campaign?->title ?? '-';

                        SendTelegramNotification::dispatch(
                            "❌ <b>DONASI DITOLAK</b>\n\n"
                            . "👤 Donatur: <b>{$donorName}</b>\n"
                            . "💰 Nominal: Rp {$amount}\n"
                            . "📋 Program: {$program}\n"
                            . "⏰ Ditolak: " . now()->format('d M Y, H:i') . "\n\n"
                            . "❌ Donasi telah ditolak."
                        );

                        Notification::make()
                            ->title('Donasi Ditolak')
                            ->body('Donasi dari ' . $donorName . ' telah ditolak.')
                            ->warning()
                            ->send();
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->poll('30s')
            ->emptyStateHeading('Semua Donasi Sudah Divalidasi')
            ->emptyStateDescription('Tidak ada donasi baru yang menunggu validasi.')
            ->emptyStateIcon('heroicon-o-check-circle');
    }
}
