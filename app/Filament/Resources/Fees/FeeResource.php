<?php

namespace App\Filament\Resources\Fees;

use App\Filament\Resources\Fees\Pages\BulkFeeGenerator;
use App\Filament\Resources\Fees\Pages\CreateFee;
use App\Filament\Resources\Fees\Pages\EditFee;
use App\Filament\Resources\Fees\Pages\ListFees;
use App\Models\Fee;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class FeeResource extends Resource
{
    protected static ?string $model = Fee::class;

    protected static string|UnitEnum|null $navigationGroup = 'Account';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('student_id')
                ->relationship('student', 'student_id')
                ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->first_name} {$record->last_name} ({$record->student_id})")
                ->searchable()
                ->preload()
                ->required(),

            TextInput::make('title')
                ->placeholder('e.g. Tuition Fee - October')
                ->required(),

            TextInput::make('amount')
                ->numeric()
                ->prefix('Rs.')
                ->required(),

            DatePicker::make('due_date'),

            Toggle::make('is_paid')
                ->label('Mark as Paid')
                ->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.first_name')
                    ->label('Student')
                    ->formatStateUsing(fn ($record) => "{$record->student->first_name} {$record->student->last_name}")
                    ->searchable()
                    ->sortable(),
                TextColumn::make('title')->searchable(),
                TextColumn::make('amount')
                    ->formatStateUsing(fn ($state) => 'Rs. ' . number_format($state))
                    ->sortable(),
                IconColumn::make('is_paid')
                    ->boolean()
                    ->label('Paid'),
                TextColumn::make('due_date')->date('j M Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('is_paid')
                    ->options([
                        '1' => 'Paid',
                        '0' => 'Unpaid',
                    ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getNavigationUrl(): string
    {
        return static::getUrl('bulk');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFees::route('/'),
            'create' => CreateFee::route('/create'),
            'edit' => EditFee::route('/{record}/edit'),
            'bulk' => BulkFeeGenerator::route('/bulk'), // <-- Add this
        ];
    }
}
