<?php

namespace App\Filament\Resources\RentalFaqs\Pages;

use App\Filament\Resources\RentalFaqs\RentalFaqResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRentalFaq extends EditRecord
{
    protected static string $resource = RentalFaqResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
