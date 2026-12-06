<?php

namespace App\Filament\Resources\Results;

use App\Filament\Resources\Results\Pages;
use App\Models\Result;
use App\Models\Student;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section; // Fixed namespace
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\EditAction; // Fixed import
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class ResultResource extends Resource
{
    protected static ?string $model = Result::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-academic-cap';
    protected static string|\UnitEnum|null $navigationGroup = 'Academics';
    protected static ?string $modelLabel = 'Exam Result';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Student Selection')
                ->description('Select the class first, then pick the student.')
                ->columns(3)
                ->schema([
                    Forms\Components\Select::make('grade')
                        ->label('Class / Grade')
                        ->options(fn () => Student::distinct()->pluck('grade', 'grade')->toArray())
                        ->live()
                        ->dehydrated(false)
                        ->required(),

                    Forms\Components\Select::make('student_id')
                        ->label('Student Name')
                        ->options(function (\Filament\Schemas\Components\Utilities\Get $get) {
                            $grade = $get('grade');
                            if (! $grade) return [];
                            return Student::where('grade', $grade)
                                ->get()
                                ->mapWithKeys(fn ($s) => [$s->id => "{$s->first_name} {$s->last_name} ({$s->student_id})"])
                                ->toArray();
                        })
                        ->searchable()
                        ->required(),

                    Forms\Components\TextInput::make('exam_name')
                        ->label('Exam Name')
                        ->placeholder('e.g. First Terminal')
                        ->required(),
                ]),

            Section::make('Subject Marks')
                ->description('Enter up to 7 subjects for this exam.')
                ->schema([
                    Forms\Components\Repeater::make('subjects')
                        ->schema([
                            Forms\Components\TextInput::make('subject')
                                ->label('Subject')
                                ->placeholder('e.g. Mathematics')
                                ->required(),
                            Forms\Components\TextInput::make('obtained_marks')
                                ->label('Obtained')
                                ->numeric()
                                ->minValue(0)
                                ->required(),
                            Forms\Components\TextInput::make('total_marks')
                                ->label('Total')
                                ->numeric()
                                ->minValue(1)
                                ->default(100)
                                ->required(),
                            Forms\Components\Select::make('grade_letter')
                                ->label('Grade')
                                ->options([
                                    'A+' => 'A+', 'A' => 'A', 'B+' => 'B+', 'B' => 'B',
                                    'C+' => 'C+', 'C' => 'C', 'D' => 'D', 'F' => 'F',
                                ])
                                ->required(),
                        ])
                        ->columns(4)
                        ->defaultItems(7)
                        ->reorderable(false)
                        ->addActionLabel('Add another subject')
                        ->collapsible(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('student.first_name')
                    ->label('Student')
                    ->formatStateUsing(fn ($record) => "{$record->student?->first_name} {$record->student?->last_name}")
                    ->description(fn ($record) => $record->student?->student_id)
                    ->searchable(['first_name', 'last_name', 'student_id'])
                    ->sortable(),

                Tables\Columns\TextColumn::make('exam_name')
                    ->label('Exam')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('subjects')
                    ->label('Subjects Entered')
                    ->formatStateUsing(fn ($state) => count($state ?? []) . ' subjects')
                    ->badge() // Fixed: use badge() on TextColumn
                    ->color('success'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Added')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([ // Fixed: renamed from actions()
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([ // Fixed: renamed from bulkActions()
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListResults::route('/'),
            'create' => Pages\CreateResult::route('/create'),
            'edit'   => Pages\EditResult::route('/{record}/edit'),
        ];
    }
}
