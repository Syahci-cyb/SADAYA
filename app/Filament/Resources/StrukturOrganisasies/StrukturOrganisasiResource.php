<?php

namespace App\Filament\Resources\StrukturOrganisasies;

use App\Filament\Resources\StrukturOrganisasies\Pages\EditStrukturOrganisasi;
use App\Filament\Resources\StrukturOrganisasies\Pages\ListStrukturOrganisasies;
use App\Filament\Resources\StrukturOrganisasies\Schemas\StrukturOrganisasiForm;
use App\Filament\Resources\StrukturOrganisasies\Tables\StrukturOrganisasiesTable;
use App\Models\StrukturOrganisasi;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class StrukturOrganisasiResource extends Resource
{
    protected static ?string $model = StrukturOrganisasi::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static string|\UnitEnum|null $navigationGroup = 'Pengguna & Keanggotaan';

    protected static ?string $navigationLabel = 'Struktur Organisasi';

    protected static ?string $modelLabel = 'Struktur Organisasi';

    protected static ?string $pluralModelLabel = 'Struktur Organisasi';

    protected static ?int $navigationSort = 10;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return StrukturOrganisasiForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StrukturOrganisasiesTable::configure($table);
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
            'index' => ListStrukturOrganisasies::route('/'),
            'edit' => EditStrukturOrganisasi::route('/{record}/edit'),
        ];
    }
}
