<?php

namespace App\Filament\Resources\BidangGalleries\Pages;

use App\Filament\Resources\BidangGalleries\BidangGalleryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBidangGalleries extends ListRecords
{
    protected static string $resource = BidangGalleryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
