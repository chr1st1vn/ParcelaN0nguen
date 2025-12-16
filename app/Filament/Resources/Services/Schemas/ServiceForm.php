<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                FileUpload::make('image_path')
                    ->label('Imagen principal')
                    ->image()
                    ->imageEditor()
                    ->disk('public')
                    ->directory('services')
                    ->visibility('public')
                    ->required()
                    ->columnSpanFull(),

                TextInput::make('title')
                    ->label('Título')
                    ->placeholder('Matrimonios, Paseos de curso, Eventos de empresa…')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function ($state, callable $set, $get) {
                        // Genera slug solo si está vacío
                        if (!filled($get('slug'))) {
                            $set('slug', Str::slug($state));
                        }
                    }),

                TextInput::make('slug')
                    ->label('Slug')
                    ->helperText('Se usa en URLs y referencias internas (ej: matrimonios)')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),

                TextInput::make('subtitle')
                    ->label('Subtítulo')
                    ->placeholder('Una celebración íntima en un entorno natural')
                    ->maxLength(255)
                    ->columnSpanFull(),

                Textarea::make('description')
                    ->label('Descripción')
                    ->rows(4)
                    ->placeholder('Describe brevemente el tipo de servicio, atmósfera, capacidad, etc.')
                    ->columnSpanFull(),

                TextInput::make('link_label')
                    ->label('Texto del botón')
                    ->placeholder('Ver galería, Cotizar este servicio…')
                    ->maxLength(100),

                TextInput::make('link_url')
                    ->label('URL del botón')
                    ->placeholder('https://tusitio.cl/...')
                    ->maxLength(255)
                    ->url(),

                TextInput::make('sort_order')
                    ->label('Orden')
                    ->numeric()
                    ->default(0)
                    ->helperText('Define el orden en que aparecerá en la web (de menor a mayor).'),

                Toggle::make('is_active')
                    ->label('Activo')
                    ->default(true),
            ]);
    }
}
