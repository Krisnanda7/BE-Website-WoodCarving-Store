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

                // SINGLE IMAGE (THUMBNAIL)
                FileUpload::make('thumbnail')
                    ->image()
                    ->directory('products/thumbnail')
                    ->visibility('public')
                    ->disk('public')
                    ->maxSize(2048) // 2 MB
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->downloadable()
                    ->openable()
                    ->imagePreviewHeight('250') // Fixed preview height
                    ->uploadingMessage('Uploading thumbnail...')
                    ->required(),

                // MULTIPLE IMAGES (GALLERY)
                FileUpload::make('gallery')
                    ->multiple()
                    ->image()
                    ->directory('products/gallery')
                    ->visibility('public')
                    ->disk('public')
                    ->maxSize(2048) // 2 MB per image
                    ->maxFiles(6) // Limit max 6 images
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->reorderable() // Allow drag & drop reorder
                    ->downloadable()
                    ->openable()
                    ->imagePreviewHeight('200') // Fixed preview height
                    ->uploadingMessage('Uploading gallery...')
                    ->panelLayout('grid')
                    ->required(),

            ]);
    }
}
