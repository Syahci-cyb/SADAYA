<?php

namespace App\Filament\Resources\Galleries\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GalleryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Upload Foto')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Foto'),
                        Textarea::make('description')
                            ->label('Deskripsi Singkat')
                            ->columnSpanFull(),
                    ]),
                    
                Section::make('Gambar')
                    ->schema([
                        FileUpload::make('image')
                            ->label('File Gambar')
                            ->image()
                            ->disk('uploads')
                            ->directory('galleries')
                            ->maxSize(2048)
                            ->imageResizeTargetWidth(800)
                            ->required()
                            ->columnSpanFull(),
                    ])
            ]);
    }
}
