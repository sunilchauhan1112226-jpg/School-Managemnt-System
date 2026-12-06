<?php

namespace App\Filament\Resources\AdmissionInquiries\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class AdmissionInquiryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('grade')
                    ->required(),
                TextInput::make('parentsNum')
                    ->required(),
                Textarea::make('additional')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
