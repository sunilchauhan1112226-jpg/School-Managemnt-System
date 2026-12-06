<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Event')
                ->schema([
                    DatePicker::make('date')
                        ->required(),
                    TextInput::make('title')
                        ->required(),
                    Textarea::make('content')
                        ->required(),
                ]),
        ]);
    }
}
