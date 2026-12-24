<?php

namespace App\Filament\Resources\RentalPolicies\Pages;

use App\Filament\Resources\RentalPolicies\RentalPolicyResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRentalPolicies extends ListRecords
{
    protected static string $resource = RentalPolicyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
