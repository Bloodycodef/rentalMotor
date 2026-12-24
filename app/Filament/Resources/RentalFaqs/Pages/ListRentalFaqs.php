<?php

namespace App\Filament\Resources\RentalFaqs\Pages;

use App\Filament\Resources\RentalFaqs\RentalFaqResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRentalFaqs extends ListRecords
{
    protected static string $resource = RentalFaqResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
