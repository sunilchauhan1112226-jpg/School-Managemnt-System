<?php

namespace App\Filament\Resources\Results\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ResultForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('student_id')
                    ->relationship('student', 'id')
                    ->required(),
                TextInput::make('exam_name')
                    ->required(),
                TextInput::make('subject')
                    ->required(),
                TextInput::make('obtained_marks')
                    ->required()
                    ->numeric(),
                TextInput::make('total_marks')
                    ->required()
                    ->numeric()
                    ->default(100),
                TextInput::make('grade_letter')
                    ->required(),
            ]);
    }
}
