<?php

namespace App\Filament\Resources\Homework;

use App\Filament\Resources\Homework\Pages\CreateHomework;
use App\Filament\Resources\Homework\Pages\EditHomework;
use App\Filament\Resources\Homework\Pages\ListHomework;
use App\Models\Homework;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class HomeworkResource extends Resource
{
    protected static ?string $model = Homework::class;

    protected static string|UnitEnum|null $navigationGroup = 'Academics';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('grade')
                ->label('Grade / Section')
                ->placeholder('e.g. Grade 8B')
                ->required()
                ->maxLength(50),

            TextInput::make('subject')
                ->required()
                ->maxLength(100),

            TextInput::make('title')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),

            Textarea::make('description')
                ->rows(4)
                ->columnSpanFull(),

            DatePicker::make('due_date')
                ->native(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('grade')->searchable()->sortable()->badge()->color('info'),
                TextColumn::make('subject')->searchable()->sortable(),
                TextColumn::make('title')->searchable()->limit(50),
                TextColumn::make('due_date')->date('j M Y')->sortable(),
                TextColumn::make('created_at')->dateTime('j M Y H:i')->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('grade')
                    ->options(fn () => Homework::query()
                        ->distinct()
                        ->orderBy('grade')
                        ->pluck('grade', 'grade')
                        ->toArray()),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListHomework::route('/'),
            'create' => CreateHomework::route('/create'),
            'edit'   => EditHomework::route('/{record}/edit'),
        ];
    }
}
