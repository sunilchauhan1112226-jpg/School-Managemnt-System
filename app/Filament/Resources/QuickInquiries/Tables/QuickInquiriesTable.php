<?php

namespace App\Filament\Resources\QuickInquiries\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class QuickInquiriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // 🔍 These must match your exact database column names!
                TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),

                TextColumn::make('created_at')
                    ->label('Submitted On')
                    ->dateTime(),
            ]);
    }
}
