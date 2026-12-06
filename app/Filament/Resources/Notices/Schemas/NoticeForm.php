<?php

namespace App\Filament\Resources\Notices\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class NoticeForm
{
    public static function configure(Schema $schema): Schema
    {
       return $schema->components([
            Section::make('Event')
                ->schema([
                    DatePicker::make('date')
                        ->required(),
                        FileUpload::make('image')
                        ->nullable(),

                    TextInput::make('title')
                        ->required(),
                    RichEditor::make('content')
                        ->required(),
                ]),
        ]);
    }
}
