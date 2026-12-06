<?php

namespace App\Filament\Resources\Attendances;

use App\Filament\Resources\Attendances\Pages\EditAttendance;
use App\Filament\Resources\Attendances\Pages\ListAttendances;
use App\Filament\Resources\Attendances\Pages\AttendanceRegister;
use App\Models\Attendance;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class AttendanceResource extends Resource
{
    protected static ?string $model = Attendance::class;

    protected static bool $shouldRegisterNavigation = true;

    public static function canCreate(): bool
    {
        return false;
    }

    protected static string|UnitEnum|null $navigationGroup = 'Academics';
    protected static ?string $navigationLabel = 'Attendance Register';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserMinus;

    // This forces the sidebar link to go to our new Bulk Page instead of the table
    public static function getNavigationUrl(): string
    {
        return static::getUrl('register');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('student_id')
                ->relationship('student', 'student_id')
                ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->first_name} {$record->last_name} ({$record->student_id})")
                ->searchable()
                ->preload()
                ->required(),

            DatePicker::make('date')
                ->required()
                ->default(now()),

            Select::make('status')
                ->options([
                    'present' => 'Present',
                    'absent' => 'Absent',
                    'holiday' => 'Holiday',
                ])
                ->required()
                ->default('present'),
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
                TextColumn::make('date')->date('j M Y')->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'present' => 'success',
                        'absent' => 'danger',
                        'holiday' => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'present' => 'Present',
                        'absent' => 'Absent',
                        'holiday' => 'Holiday',
                    ]),
                SelectFilter::make('student_id')
                    ->relationship('student', 'student_id')
                    ->label('Student ID'),
            ])
            ->defaultSort('date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAttendances::route('/'),
            'register' => AttendanceRegister::route('/register'), // ← Added this
            'edit' => EditAttendance::route('/{record}/edit'),
        ];
    }
}
