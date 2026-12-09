<?php

namespace App\Filament\Resources\StrukturOrganisasies\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Schema;

class StrukturOrganisasiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Placeholder::make('jabatan')
                    ->label('Jabatan')
                    ->content(fn ($record) => $record?->jabatan ?? '-'),
                Placeholder::make('parent.jabatan')
                    ->label('Jabatan Induk')
                    ->content(fn ($record) => $record?->parent?->jabatan ?? 'Root'),
                \Filament\Forms\Components\TextInput::make('nama')
                    ->label('Nama Pejabat')
                    ->maxLength(255)
                    ->nullable()
                    ->placeholder('Masukkan nama pejabat')
                    ->columnSpanFull(),
                FileUpload::make('foto_url')
                    ->label('Foto')
                    ->image()
                    ->disk('uploads')
                    ->directory('struktur-organisasi')
                    ->maxSize(2048)
                    ->imageResizeTargetWidth(400)
                    ->nullable()
                    ->columnSpanFull(),
            ]);
    }
}
