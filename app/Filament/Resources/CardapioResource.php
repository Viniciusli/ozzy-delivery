<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CardapioResource\Pages;
use App\Filament\Resources\CardapioResource\RelationManagers;
use App\Models\Cardapio;
use Dom\Text;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CardapioResource extends Resource
{
    protected static ?string $model = Cardapio::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('nome')
                    ->required(),
                TextInput::make('descricao')
                    ->nullable()
                    ->label('Descrição'),
                TextInput::make('preco')
                    ->label('Preço')
                    // colocar campo Preço com cidilha
                    ->prefix('R$')
                    ->numeric()
                    ->inputMode('decimal')
                    ->mask('99.99')
                    ->required(),
                Toggle::make('disponivel')
                    ->onColor('success')
                    ->offColor('danger'),
                FileUpload::make('imagem')
                    ->disk('public')
                    ->directory('cardapio')
                    ->visibility('public')
                    ->required()
                    ->image()
                    ->imageEditor()
                    ->imageEditorAspectRatios([
                        null,
                        '16:9',
                        '4:3',
                        '1:1',
                    ])
                    ->acceptedFileTypes(['image/*']),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nome'),
                TextColumn::make('descricao'),
                TextColumn::make('preco'),
                TextColumn::make('disponibilidade')
                    ->label('Disponível'),
                ImageColumn::make('imagem'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListCardapios::route('/'),
            'create' => Pages\CreateCardapio::route('/create'),
            'edit' => Pages\EditCardapio::route('/{record}/edit'),
        ];
    }
}
