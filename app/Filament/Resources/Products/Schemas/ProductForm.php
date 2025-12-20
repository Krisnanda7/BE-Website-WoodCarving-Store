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
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->preload()
                    ->required(),

                TextInput::make('price')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),

                Textarea::make('description')
                    ->nullable(),

               FileUpload::make('thumbnail')
                    ->image()
                    ->disk('public')
                    ->directory('products/thumbnail')
                    ->maxSize(5120)
                    ->fetchFileInformation(false)
                    ->imagePreviewHeight('60px')
                    ->openable(false)
                    ->downloadable(false),

                FileUpload::make('gallery')
                    ->image()
                    ->multiple()
                    ->disk('public')
                    ->maxFiles(5)
                    ->maxSize(5120)
                    ->directory('products/gallery')
                    ->fetchFileInformation(false)
                    ->reorderable()
                    ->imagePreviewHeight('60px')
                    ->openable(false)
                    ->downloadable(false),
            ]);
    }
}
