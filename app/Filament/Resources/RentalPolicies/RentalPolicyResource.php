<?php

namespace App\Filament\Resources\RentalPolicies;

use App\Filament\Resources\RentalPolicies\Pages\CreateRentalPolicy;
use App\Filament\Resources\RentalPolicies\Pages\EditRentalPolicy;
use App\Filament\Resources\RentalPolicies\Pages\ListRentalPolicies;
use App\Filament\Resources\RentalPolicies\Schemas\RentalPolicyForm;
use App\Filament\Resources\RentalPolicies\Tables\RentalPoliciesTable;
use App\Models\RentalPolicy;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class RentalPolicyResource extends Resource
{
    protected static ?string $model = RentalPolicy::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = 'Informasi Rental';

    protected static ?string $modelLabel = 'Informasi Rental';

    protected static ?string $pluralModelLabel = 'Syarat & Kebijakan Rental';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return RentalPolicyForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RentalPoliciesTable::configure($table);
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
            'index' => ListRentalPolicies::route('/'),
            'create' => CreateRentalPolicy::route('/create'),
            'edit' => EditRentalPolicy::route('/{record}/edit'),
        ];
    }
}
