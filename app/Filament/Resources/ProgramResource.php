<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProgramResource\Pages;
use App\Filament\Resources\ProgramResource\RelationManagers;
use App\Models\Program;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProgramResource extends Resource
{
    // Menyambungkan dengan Model Program
    protected static ?string $model = Program::class;

    // Mengganti icon di menu sidebar (Bintang)
    protected static ?string $navigationIcon = 'heroicon-o-star';
    
    // Mengubah nama menu di sidebar menjadi bahasa Indonesia
    protected static ?string $navigationLabel = 'Program Belajar';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->label('Nama Program'),
                
                Forms\Components\TextInput::make('icon')
                    ->maxLength(255)
                    ->label('Ikon (Gunakan Emoji Windows: Win + Titik)'),
                
                Forms\Components\Select::make('color_theme')
                    ->options([
                        'yellow' => 'Kuning',
                        'pink' => 'Merah Muda',
                        'green' => 'Hijau',
                        'sky' => 'Biru',
                    ])
                    ->default('sky')
                    ->label('Warna Tema Kartu'),
                
                Forms\Components\Textarea::make('description')
                    ->required()
                    ->columnSpanFull()
                    ->label('Deskripsi Program'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('icon')
                    ->label('Ikon'),
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->label('Nama Program'),
                Tables\Columns\TextColumn::make('color_theme')
                    ->label('Warna Tema'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPrograms::route('/'),
            'create' => Pages\CreateProgram::route('/create'),
            'edit' => Pages\EditProgram::route('/{record}/edit'),
        ];
    }
}