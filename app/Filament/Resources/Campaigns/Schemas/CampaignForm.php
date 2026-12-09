<?php

namespace App\Filament\Resources\Campaigns\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CampaignForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Program Donasi')
                    ->schema([
                        Select::make('category_id')
                            ->label('Kategori')
                            ->relationship('category', 'name')
                            ->required(),
                        TextInput::make('title')
                            ->label('Judul Program')
                            ->required()
                            ->live(debounce: 500)
                            ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state))),
                        TextInput::make('slug')
                            ->readOnly()
                            ->dehydrated()
                            ->required()
                            ->unique(ignoreRecord: true),
                        DatePicker::make('end_date')
                            ->label('Batas Waktu (Opsional)'),
                        Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true)
                            ->required(),
                    ])->columns(2),

                Section::make('Detail Keuangan')
                    ->schema([
                        TextInput::make('target_amount')
                            ->label('Target Dana (Opsional)')
                            ->numeric()
                            ->prefix('Rp'),
                        TextInput::make('current_amount')
                            ->label('Dana Terkumpul')
                            ->numeric()
                            ->prefix('Rp')
                            ->readOnly()
                            ->hiddenOn('create')
                            ->required(),
                    ])->columns(2),

                Section::make('Konten & Dokumentasi')
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('image')
                            ->label('Gambar Utama')
                            ->image()
                            ->disk('uploads')
                            ->directory('campaigns')
                            ->maxSize(2048)
                            ->imageResizeTargetWidth(600)
                            ->imageResizeTargetHeight(400)
                            ->columnSpanFull(),
                        RichEditor::make('description')
                            ->label('Cerita/Detail Program')
                            ->required()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
