<?php

namespace App\Filament\Resources\StrukturOrganisasies\Pages;

use App\Filament\Resources\StrukturOrganisasies\StrukturOrganisasiResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditStrukturOrganisasi extends EditRecord
{
    protected static string $resource = StrukturOrganisasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
