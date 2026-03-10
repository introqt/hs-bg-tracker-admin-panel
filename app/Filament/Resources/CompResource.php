<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CompResource\Pages;
use App\Models\Card;
use App\Models\Comp;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CompResource extends Resource
{
    protected static ?string $model = Comp::class;

    protected static ?string $navigationIcon = 'heroicon-o-puzzle-piece';

    protected static ?string $navigationGroup = 'Game Data';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        $cardOptions = fn () => Card::orderBy('name')
            ->get()
            ->mapWithKeys(fn (Card $card) => [
                $card->dbf_id => "{$card->name} (T{$card->tech_level}) [{$card->dbf_id}]",
            ])
            ->all();

        return $form
            ->schema([
                Forms\Components\Section::make('General')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Forms\Components\TextInput::make('external_id')
                            ->label('External ID (HSReplay)')
                            ->numeric()
                            ->unique(ignoreRecord: true),
                    ]),

                Forms\Components\Section::make('Tier & Difficulty')
                    ->columns(4)
                    ->schema([
                        Forms\Components\Select::make('tier')
                            ->required()
                            ->options([
                                1 => 'S Tier',
                                2 => 'A Tier',
                                3 => 'B Tier',
                                4 => 'C Tier',
                                5 => 'D Tier',
                            ]),
                        Forms\Components\TextInput::make('tier_rank')
                            ->numeric()
                            ->default(0),
                        Forms\Components\Select::make('previous_tier')
                            ->options([
                                1 => 'S Tier',
                                2 => 'A Tier',
                                3 => 'B Tier',
                                4 => 'C Tier',
                                5 => 'D Tier',
                            ]),
                        Forms\Components\Select::make('difficulty')
                            ->required()
                            ->options([
                                1 => 'Easy',
                                2 => 'Medium',
                                3 => 'Hard',
                            ]),
                    ]),

                Forms\Components\Section::make('Cards')
                    ->schema([
                        Forms\Components\Select::make('coreCardIds')
                            ->label('Core Cards')
                            ->multiple()
                            ->searchable()
                            ->options($cardOptions)
                            ->afterStateHydrated(function (Forms\Components\Select $component, ?Comp $record) {
                                if ($record) {
                                    $component->state(
                                        $record->coreCards()->pluck('cards.dbf_id')->all()
                                    );
                                }
                            }),
                        Forms\Components\Select::make('addonCardIds')
                            ->label('Addon Cards')
                            ->multiple()
                            ->searchable()
                            ->options($cardOptions)
                            ->afterStateHydrated(function (Forms\Components\Select $component, ?Comp $record) {
                                if ($record) {
                                    $component->state(
                                        $record->addonCards()->pluck('cards.dbf_id')->all()
                                    );
                                }
                            }),
                        Forms\Components\Select::make('representative_card_id')
                            ->label('Representative Card')
                            ->searchable()
                            ->options($cardOptions),
                    ]),

                Forms\Components\Section::make('Description')
                    ->schema([
                        Forms\Components\Textarea::make('summary')->rows(2),
                        Forms\Components\Textarea::make('how_to_play')->rows(5),
                        Forms\Components\Textarea::make('when_to_commit')->rows(2),
                    ]),

                Forms\Components\Section::make('Visibility')
                    ->schema([
                        Forms\Components\Toggle::make('hidden')
                            ->label('Hidden from overlay'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('tier')
                    ->colors([
                        'success' => 1,
                        'info' => 2,
                        'warning' => 3,
                        'danger' => fn ($state) => $state >= 4,
                    ])
                    ->formatStateUsing(fn ($state) => match ($state) {
                        1 => 'S',
                        2 => 'A',
                        3 => 'B',
                        4 => 'C',
                        5 => 'D',
                        default => $state,
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('difficulty')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        1 => 'Easy',
                        2 => 'Medium',
                        3 => 'Hard',
                        default => $state,
                    })
                    ->sortable(),
                Tables\Columns\IconColumn::make('hidden')
                    ->boolean()
                    ->trueIcon('heroicon-o-eye-slash')
                    ->falseIcon('heroicon-o-eye'),
                Tables\Columns\TextColumn::make('slug')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('tier')
                    ->options([
                        1 => 'S Tier',
                        2 => 'A Tier',
                        3 => 'B Tier',
                        4 => 'C Tier',
                        5 => 'D Tier',
                    ]),
                Tables\Filters\SelectFilter::make('difficulty')
                    ->options([
                        1 => 'Easy',
                        2 => 'Medium',
                        3 => 'Hard',
                    ]),
                Tables\Filters\TernaryFilter::make('hidden'),
            ])
            ->defaultSort('tier');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListComps::route('/'),
            'create' => Pages\CreateComp::route('/create'),
            'edit' => Pages\EditComp::route('/{record}/edit'),
        ];
    }
}
