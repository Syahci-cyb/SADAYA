<?php

namespace App\Filament\Resources\BidangGalleries;

use App\Filament\Resources\BidangGalleries\Pages\CreateBidangGallery;
use App\Filament\Resources\BidangGalleries\Pages\EditBidangGallery;
use App\Filament\Resources\BidangGalleries\Pages\ListBidangGalleries;
use App\Filament\Resources\BidangGalleries\Schemas\BidangGalleryForm;
use App\Filament\Resources\BidangGalleries\Tables\BidangGalleriesTable;
use App\Models\BidangGallery;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BidangGalleryResource extends Resource
{
    protected static ?string $model = BidangGallery::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-folder';

    protected static string|\UnitEnum|null $navigationGroup = 'Publikasi & Berita';

    protected static ?string $navigationLabel = 'Galeri Bidang';

    protected static ?string $label = 'Galeri Bidang';

    protected static ?string $pluralModelLabel = 'Galeri Bidang';

    protected static ?string $modelLabel = 'Galeri Bidang';

    public static function form(Schema $schema): Schema
    {
        return BidangGalleryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BidangGalleriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBidangGalleries::route('/'),
            'create' => CreateBidangGallery::route('/create'),
            'edit' => EditBidangGallery::route('/{record}/edit'),
        ];
    }
}
