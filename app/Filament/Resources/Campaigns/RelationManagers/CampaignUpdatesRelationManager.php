<?php

namespace App\Filament\Resources\Campaigns\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CampaignUpdatesRelationManager extends RelationManager
{
    protected static string $relationship = 'campaignUpdates';
    
    protected static ?string $title = 'Kabar Terbaru (Updates)';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul Update')
                    ->required()
                    ->columnSpanFull(),
                RichEditor::make('content')
                    ->label('Isi Kabar Terbaru')
                    ->required()
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->label('Foto Dokumentasi (Opsional)')
                    ->image()
                    ->disk('uploads')
                    ->directory('campaign_updates')
                    ->maxSize(2048)
                    ->imageResizeTargetWidth(600)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                ImageColumn::make('image')
                    ->label('Foto')
                    ->disk('uploads'),
                TextColumn::make('title')
                    ->label('Judul Update')
                    ->searchable()
                    ->limit(50),
                TextColumn::make('created_at')
                    ->label('Tanggal Laporan')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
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
            ->defaultSort('created_at', 'desc');
    }
}
