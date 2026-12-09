<?php

namespace App\Filament\Resources\BidangGalleries\Pages;

use App\Filament\Resources\BidangGalleries\BidangGalleryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBidangGallery extends EditRecord
{
    protected static string $resource = BidangGalleryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
