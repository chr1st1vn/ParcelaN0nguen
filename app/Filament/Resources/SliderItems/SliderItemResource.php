<?php

namespace App\Filament\Resources\SliderItems;

use App\Filament\Resources\SliderItems\Pages\CreateSliderItem;
use App\Filament\Resources\SliderItems\Pages\EditSliderItem;
use App\Filament\Resources\SliderItems\Pages\ListSliderItems;
use App\Filament\Resources\SliderItems\Schemas\SliderItemForm;
use App\Filament\Resources\SliderItems\Tables\SliderItemsTable;
use App\Models\SliderItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SliderItemResource extends Resource
{
    protected static string|UnitEnum|null $navigationGroup = 'Sitio Publico ';
    protected static ?string $navigationLabel = 'Slider principal';
    protected static ?string $modelLabel = 'slide';
    protected static ?string $pluralModelLabel = 'slides';
    protected static ?string $model = SliderItem::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-photo';

    public static function form(Schema $schema): Schema
    {
        return SliderItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SliderItemsTable::configure($table);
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
            'index' => ListSliderItems::route('/'),
            'create' => CreateSliderItem::route('/create'),
            'edit' => EditSliderItem::route('/{record}/edit'),
        ];
    }
}
