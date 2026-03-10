<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CardResource\Pages;
use App\Models\Card;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CardResource extends Resource
{
    protected static ?string $model = Card::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Game Data';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Identity')
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('dbf_id')
                            ->label('DBF ID')
                            ->required()
                            ->numeric()
                            ->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('card_id')
                            ->label('Card ID')
                            ->required(),
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                    ]),

                Forms\Components\Section::make('Stats')
                    ->columns(4)
                    ->schema([
                        Forms\Components\TextInput::make('attack')->numeric(),
                        Forms\Components\TextInput::make('health')->numeric(),
                        Forms\Components\TextInput::make('cost')->numeric(),
                        Forms\Components\TextInput::make('tech_level')
                            ->label('Tavern Tier')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(7),
                    ]),

                Forms\Components\Section::make('Classification')
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('type')->default('MINION'),
                        Forms\Components\TextInput::make('set_name')->label('Set'),
                        Forms\Components\TextInput::make('race'),
                        Forms\Components\TextInput::make('card_class')->label('Class'),
                        Forms\Components\TextInput::make('rarity'),
                        Forms\Components\Toggle::make('is_battlegrounds_pool_minion')
                            ->label('BG Pool Minion'),
                        Forms\Components\Toggle::make('elite'),
                    ]),

                Forms\Components\Section::make('Text & References')
                    ->schema([
                        Forms\Components\Textarea::make('text')
                            ->label('Card Text')
                            ->rows(3),
                        Forms\Components\TextInput::make('battlegrounds_premium_dbf_id')
                            ->label('Golden Version DBF ID')
                            ->numeric(),
                        Forms\Components\TextInput::make('hero_power_dbf_id')
                            ->label('Hero Power DBF ID')
                            ->numeric(),
                        Forms\Components\TextInput::make('artist'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('dbf_id')
                    ->label('DBF ID')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tech_level')
                    ->label('Tier')
                    ->sortable(),
                Tables\Columns\TextColumn::make('race')
                    ->sortable(),
                Tables\Columns\TextColumn::make('set_name')
                    ->label('Set')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_battlegrounds_pool_minion')
                    ->label('Pool')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('tech_level')
                    ->label('Tavern Tier')
                    ->options([
                        1 => 'Tier 1',
                        2 => 'Tier 2',
                        3 => 'Tier 3',
                        4 => 'Tier 4',
                        5 => 'Tier 5',
                        6 => 'Tier 6',
                        7 => 'Tier 7',
                    ]),
                Tables\Filters\SelectFilter::make('race')
                    ->options(fn () => Card::whereNotNull('race')
                        ->distinct()
                        ->pluck('race', 'race')
                        ->sort()
                        ->all()),
                Tables\Filters\SelectFilter::make('set_name')
                    ->label('Set')
                    ->options(fn () => Card::whereNotNull('set_name')
                        ->distinct()
                        ->pluck('set_name', 'set_name')
                        ->sort()
                        ->all()),
            ])
            ->defaultSort('name');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCards::route('/'),
            'create' => Pages\CreateCard::route('/create'),
            'edit' => Pages\EditCard::route('/{record}/edit'),
        ];
    }
}
