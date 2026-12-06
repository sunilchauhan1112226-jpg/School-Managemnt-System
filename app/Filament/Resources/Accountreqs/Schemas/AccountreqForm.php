<?php

namespace App\Filament\Resources\Accountreqs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AccountreqForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('FirstName')
                    ->required(),
                TextInput::make('LastName')
                    ->required(),
                TextInput::make('studentId')
                    ->required(),
                TextInput::make('grade')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
            ]);
    }
}
