<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BarangResource\Pages;
use App\Models\Barang;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

// tambahan
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

class BarangResource extends Resource
{
    protected static ?string $model = Barang::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                TextInput::make('kode_barang')
                    ->default(fn () => Barang::getKodeBarang())
                    ->label('Kode Barang')
                    ->required()
                    ->readonly(),

                TextInput::make('nama_barang')
                    ->required()
                    ->placeholder('Masukkan nama barang'),

                TextInput::make('harga_barang')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->placeholder('Masukkan harga barang'),

                FileUpload::make('foto')
                    ->directory('foto')
                    ->image()
                    ->required(),

                TextInput::make('stok')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->placeholder('Masukkan stok barang'),

                TextInput::make('rating')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->placeholder('Masukkan rating barang'),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('kode_barang')
                    ->searchable(),

                TextColumn::make('nama_barang')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('harga_barang')
                    ->label('Harga Barang')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->alignRight()
                    ->sortable(),

                ImageColumn::make('foto'),

                TextColumn::make('stok'),

                TextColumn::make('rating'),

            ])
            ->actions([

                Tables\Actions\ViewAction::make(),

                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make(),

            ])
            ->bulkActions([

                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),

            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBarangs::route('/'),
            'create' => Pages\CreateBarang::route('/create'),
            'edit' => Pages\EditBarang::route('/{record}/edit'),
        ];
    }
}