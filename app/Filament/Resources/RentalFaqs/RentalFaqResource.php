<?php

namespace App\Filament\Resources\RentalFaqs;

use App\Filament\Resources\RentalFaqs\Pages\CreateRentalFaq;
use App\Filament\Resources\RentalFaqs\Pages\EditRentalFaq;
use App\Filament\Resources\RentalFaqs\Pages\ListRentalFaqs;
use App\Filament\Resources\RentalFaqs\Schemas\RentalFaqForm;
use App\Filament\Resources\RentalFaqs\Tables\RentalFaqsTable;
use App\Models\RentalFaq;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class RentalFaqResource extends Resource
{
    protected static ?string $model = RentalFaq::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQuestionMarkCircle;

    protected static string|UnitEnum|null $navigationGroup = 'Informasi Rental';

    protected static ?string $modelLabel = 'FAQ';

    protected static ?string $pluralModelLabel = 'Tanya Jawab (FAQ)';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return RentalFaqForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RentalFaqsTable::configure($table);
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
            'index' => ListRentalFaqs::route('/'),
            'create' => CreateRentalFaq::route('/create'),
            'edit' => EditRentalFaq::route('/{record}/edit'),
        ];
    }
}
