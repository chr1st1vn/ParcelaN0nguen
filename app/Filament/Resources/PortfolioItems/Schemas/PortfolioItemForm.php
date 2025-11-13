<?php

namespace App\Filament\Resources\PortfolioItems\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PortfolioItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('portfolio_category_id')
                    ->label('Categoría')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),

                TextInput::make('title')
                    ->label('Título')
                    ->required()
                    ->maxLength(255),

                TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->maxLength(255),

                TextInput::make('short_description')
                    ->label('Descripción corta')
                    ->maxLength(500),

                RichEditor::make('description')
                    ->label('Descripción')
                    ->columnSpanFull(),

                DatePicker::make('event_date')
                    ->label('Fecha del evento'),

                TextInput::make('location')
                    ->label('Lugar')
                    ->maxLength(255),

                FileUpload::make('cover_image_path')
                    ->label('Imagen de portada')
                    ->image()
                    ->directory('portfolio/covers'),

                Toggle::make('is_featured')
                    ->label('Destacado'),

                Toggle::make('is_active')
                    ->label('Activo')
                    ->default(true),
            ]);
    }
}
