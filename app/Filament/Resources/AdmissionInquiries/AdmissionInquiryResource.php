<?php

namespace App\Filament\Resources\AdmissionInquiries;

use App\Filament\Resources\AdmissionInquiries\Pages\ListAdmissionInquiries;
use App\Models\AdmissionInquiry;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class AdmissionInquiryResource extends Resource
{
    protected static ?string $model = AdmissionInquiry::class;

    protected static string|UnitEnum|null $navigationGroup = 'Inquiries';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBellAlert;

    protected static ?string $recordTitleAttribute = 'name';

    // 🔒 1. Disable Create Button & Creation Routes
    public static function canCreate(): bool
    {
        return false;
    }

    // 🔒 2. Disable Edit Buttons & Editing Routes
    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Student Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('grade')
                    ->label('Grade Applied')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                // 🎯 Maps directly to your DB column: parentsNum
                TextColumn::make('parentsNum')
                    ->label('Parent Contact')
                    ->searchable(),

                TextColumn::make('created_at')
                    ->label('Submitted On')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            // 👁️ Read-Only row actions (View modal and Delete option)
            ->recordActions([
                ViewAction::make()
                    ->form([
                        TextInput::make('name')
                            ->label('Name'),
                        TextInput::make('grade')
                            ->label('Grade Applied'),
                        TextInput::make('parentsNum')
                            ->label('Parents Contact'),
                        Textarea::make('additional')
                            ->label('Message Content')
                            ->rows(9)
                        // ✅ Only shows this field in the view modal if it actually has data
                        // ->visible(fn ($record) => !blank($record?->additional)),
                    ]),
                DeleteAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAdmissionInquiries::route('/'),
        ];
    }
}
