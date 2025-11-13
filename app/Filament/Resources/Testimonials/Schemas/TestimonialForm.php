<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('author_name')
                    ->label('Nombre')
                    ->required()
                    ->maxLength(255),

                TextInput::make('author_role')
                    ->label('Rol / tipo de cliente')
                    ->maxLength(255),

                TextInput::make('author_company')
                    ->label('Empresa / evento')
                    ->maxLength(255),

                Textarea::make('content')
                    ->label('Testimonio')
                    ->rows(5)
                    ->required()
                    ->columnSpanFull(),

                TextInput::make('rating')
                    ->label('Puntuación (1-5)')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(5),

                FileUpload::make('photo_path')
                    ->label('Foto')
                    ->image()
                    ->directory('testimonials'),

                Toggle::make('is_featured')
                    ->label('Destacado'),

                Toggle::make('is_active')
                    ->label('Activo')
                    ->default(true),
            ]);
    }
}
