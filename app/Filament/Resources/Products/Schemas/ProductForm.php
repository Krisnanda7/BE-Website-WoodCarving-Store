<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->searchable(),
                TextInput::make('price')
                    ->numeric()
                    ->prefix('Rp'),
                Textarea::make('description'),
                FileUpload::make('thumbnail')
                    ->image(),
            ]);
    }
}
