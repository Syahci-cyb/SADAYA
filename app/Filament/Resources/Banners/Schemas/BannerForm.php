<?php

namespace App\Filament\Resources\Banners\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                    ->image()
                    ->disk('uploads')
                    ->directory('banners')
                    ->maxSize(2048)
                    ->imageResizeTargetWidth(1200)
                    ->imageResizeTargetHeight(550)
                    ->required()
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->label('Tampilkan di Slider')
                    ->default(true)
                    ->required(),
            ]);
    }
}
