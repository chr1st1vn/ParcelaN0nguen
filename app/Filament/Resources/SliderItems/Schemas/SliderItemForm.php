<?php

namespace App\Filament\Resources\SliderItems\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SliderItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image_path')
                    ->label('Imagen')
                    ->image()
                    ->imageEditor()
                    ->disk('public')         // 👈 aquí lo cambiamos
                    ->directory('slider')
                    ->visibility('public')
                    ->required()
                    ->columnSpanFull(),


                TextInput::make('title')
                    ->label('Título')
                    ->maxLength(255),

                TextInput::make('subtitle')
                    ->label('Subtítulo')
                    ->maxLength(255),

                TextInput::make('button_label')
                    ->label('Texto del botón')
                    ->maxLength(100),

                TextInput::make('button_url')
                    ->label('URL del botón')
                    ->maxLength(255)
                    ->url(),

                TextInput::make('sort_order')
                    ->label('Orden')
                    ->numeric()
                    ->default(0),

                Toggle::make('is_active')
                    ->label('Activo')
                    ->default(true),
            ]);
    }
}
