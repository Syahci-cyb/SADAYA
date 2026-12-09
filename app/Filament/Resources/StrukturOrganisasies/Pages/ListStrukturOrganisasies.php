<?php

namespace App\Filament\Resources\StrukturOrganisasies\Pages;

use App\Filament\Resources\StrukturOrganisasies\StrukturOrganisasiResource;
use Filament\Resources\Pages\ListRecords;

class ListStrukturOrganisasies extends ListRecords
{
    protected static string $resource = StrukturOrganisasiResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
