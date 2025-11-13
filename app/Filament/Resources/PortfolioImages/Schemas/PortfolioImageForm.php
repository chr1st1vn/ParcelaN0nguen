<?php

namespace App\Filament\Resources\PortfolioImages\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PortfolioImageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('portfolio_item_id')
                    ->label('Proyecto')
                    ->relationship('item', 'title')
                    ->searchable()
                    ->preload()
                    ->required(),

                FileUpload::make('image_path')
                    ->label('Imagen')
                    ->image()
                    ->directory('portfolio/images')
                    ->required(),

                TextInput::make('caption')
                    ->label('Pie de foto')
                    ->maxLength(255),

                TextInput::make('sort_order')
                    ->label('Orden')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
