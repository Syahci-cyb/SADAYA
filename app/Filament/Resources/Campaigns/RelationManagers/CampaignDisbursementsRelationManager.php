<?php

namespace App\Filament\Resources\Campaigns\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CampaignDisbursementsRelationManager extends RelationManager
{
    protected static string $relationship = 'campaignDisbursements';
    
    protected static ?string $title = 'Laporan Pencairan Dana';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('amount')
                    ->label('Nominal Dicairkan (Rp)')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
                TextInput::make('platform_fee')
                    ->label('Biaya Platform / Hosting (Rp)')
                    ->numeric()
                    ->prefix('Rp')
                    ->default(0)
                    ->helperText('Biaya operasional platform untuk pencairan ini'),
                DatePicker::make('disbursement_date')
                    ->label('Tanggal Pencairan')
                    ->required(),
                TextInput::make('recipient_name')
                    ->label('Penerima Dana')
                    ->required(),
                Select::make('status')
                    ->label('Status Laporan')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved (Disetujui)',
                    ])
                    ->default('pending')
                    ->required(),
                Textarea::make('description')
                    ->label('Rincian Penggunaan Dana')
                    ->required()
                    ->columnSpanFull(),
                FileUpload::make('proof_of_transfer')
                    ->label('Bukti Transfer / Kuitansi (Opsional)')
                    ->image()
                    ->disk('uploads')
                    ->directory('disbursements')
                    ->maxSize(2048)
                    ->imageResizeTargetWidth(600)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('amount')
            ->columns([
                TextColumn::make('amount')
                    ->label('Nominal')
                    ->numeric()
                    ->money('idr')
                    ->sortable(),
                TextColumn::make('platform_fee')
                    ->label('Biaya Platform')
                    ->numeric()
                    ->money('idr')
                    ->default(0),
                TextColumn::make('recipient_name')
                    ->label('Penerima')
                    ->searchable(),
                TextColumn::make('disbursement_date')
                    ->label('Tanggal Pencairan')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        default => 'gray',
                    }),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                //
            ])
            ->defaultSort('disbursement_date', 'desc');
    }
}
