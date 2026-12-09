<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Artikel / Berita')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Berita')
                            ->required()
                            ->live(debounce: 500)
                            ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state))),
                        TextInput::make('slug')
                            ->readOnly()
                            ->dehydrated()
                            ->required()
                            ->unique(ignoreRecord: true),
                        Toggle::make('is_published')
                            ->label('Publikasikan')
                            ->default(false)
                            ->required(),
                        DateTimePicker::make('published_at')
                            ->label('Tanggal Publikasi')
                            ->default(now()),
                    ])->columns(2),

                Section::make('Gambar')
                    ->schema([
                        FileUpload::make('image')
                            ->label('Thumbnail')
                            ->image()
                            ->disk('uploads')
                            ->directory('posts')
                            ->maxSize(2048)
                            ->imageResizeTargetWidth(600)
                            ->columnSpanFull(),
                    ]),

                Section::make("Konten ")
                    ->columnSpanFull()
                    ->schema([
                        RichEditor::make('content')
                            ->label('Isi Berita')
                            ->required()
                            ->columnSpanFull(),
                    ]),

                Section::make('SEO')
                    ->description('Pengaturan SEO untuk mesin pencari (opsional)')
                    ->schema([
                        TextInput::make('meta_description')
                            ->label('Meta Description')
                            ->maxLength(160)
                            ->helperText('Deskripsi singkat untuk search engine (maks 160 karakter)')
                            ->columnSpanFull(),
                        TextInput::make('meta_keywords')
                            ->label('Meta Keywords')
                            ->helperText('Kata kunci dipisahkan koma, contoh: donasi, kemanusiaan, relawan')
                            ->columnSpanFull(),
                    ])->columnSpanFull()
            ]);
    }
}
