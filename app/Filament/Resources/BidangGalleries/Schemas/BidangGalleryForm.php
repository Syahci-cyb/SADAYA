<?php

namespace App\Filament\Resources\BidangGalleries\Schemas;

use App\Models\BidangGallery;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BidangGalleryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Bidang')
                    ->schema([
                        Select::make('bidang')
                            ->label('Bidang / Kategori')
                            ->options(BidangGallery::bidangOptions())
                            ->required()
                            ->searchable(),
                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                    ]),

                Section::make('Keterangan')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Foto'),
                        TextInput::make('description')
                            ->label('Keterangan Singkat'),
                    ]),

                Section::make('Gambar')
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('image')
                            ->label('Foto Dokumentasi Kegiatan')
                            ->image()
                            ->disk('uploads')
                            ->directory('bidang_galleries')
                            ->maxSize(2048)
                            ->imageResizeTargetWidth(800)
                            ->required()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
