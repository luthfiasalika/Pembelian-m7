<?php

namespace App\Filament\Resources;

// Tambahan
use Filament\Forms\Components\TextInput; //kita menggunakan textinput
use Filament\Forms\Components\Grid;
use Filament\Tables\Columns\TextColumn;

use App\Filament\Resources\CoaResource\Pages;
use App\Filament\Resources\CoaResource\RelationManagers;
use App\Models\Coa;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CoaResource extends Resource //ini file yang ngatur crud tabel coa di filament
{
    protected static ?string $model = Coa::class; //ngasih tau make model terhubung ke tabel coa

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form //ngatur tampilan create & edit coa
    {
        return $form
            ->schema([
                //isikan dengan input type form
                Grid::make(1) // Membuat hanya 1 kolom
                ->schema([
                    TextInput::make('kode_akun')
                        ->required()
                        ->placeholder('Masukkan kode akun')
                    ,
                    TextInput::make('nama_akun')
                        ->autocapitalize('words')
                        ->label('Nama akun')
                        ->required()
                        ->placeholder('Masukkan nama akun')
                    ,
                ]),
            ]);
    }

    public static function table(Table $table): Table //ngatur tampilan tabel di admincoa
    {
        return $table
            ->columns([
                //isikan kolom mana saja yang akan ditampilkan di sini
                TextColumn::make('kode_akun'),
                TextColumn::make('nama_akun'), 
            ])
            ->filters([
                //untuk membuat filter dropdown  berdasarkan header akun
            ])
            ->actions([
                // ngatur view, edit ,delete Tables\Actions\EditAction::make(),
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
        return [
            //
        ];
    }

    public static function getPages(): array //ngatur url dibawah index
    {
        return [
            'index' => Pages\ListCoas::route('/'), //halaman utama
            'create' => Pages\CreateCoa::route('/create'), //halaman tambah data
            'edit' => Pages\EditCoa::route('/{record}/edit'),
        ];
    }
}