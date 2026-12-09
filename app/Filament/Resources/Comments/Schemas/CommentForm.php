<?php

namespace App\Filament\Resources\Comments\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class CommentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('post_id')
                    ->label('Berita')
                    ->relationship('post', 'title')
                    ->searchable()
                    ->disabled(),
                Select::make('user_id')
                    ->label('Penulis')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->disabled(),
                Textarea::make('body')
                    ->label('Isi Komentar')
                    ->required()
                    ->maxLength(1000)
                    ->columnSpanFull(),
            ]);
    }
}