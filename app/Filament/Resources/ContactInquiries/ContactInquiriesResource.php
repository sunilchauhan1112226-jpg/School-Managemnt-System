<?php

namespace App\Filament\Resources\ContactInquiries;

use App\Filament\Resources\ContactInquiries\Pages\ListContactInquiries;
use App\Models\ContactInquiry;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

// ✅ FIXED: Imported Table Actions so data maps correctly into the modal
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

class ContactInquiriesResource extends Resource
{
    protected static ?string $model = ContactInquiry::class;

    protected static string|UnitEnum|null $navigationGroup = 'Inquiries';


    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBellAlert;

    protected static ?string $recordTitleAttribute = 'name';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Email Address')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('subject')
                    ->label('Subject')
                    ->searchable(),

                TextColumn::make('created_at')
                    ->label('Submitted On')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([ // ✅ Using proper actions array block
                ViewAction::make()
                    ->form([
                        TextInput::make('name')
                            ->label('Name'),
                        TextInput::make('email')
                            ->label('Email Address'),
                        TextInput::make('subject')
                            ->label('Subject'),
                        Textarea::make('content')
                            ->label('Message Content')
                            ->rows(9)
                        // ✅ Only shows this field in the view modal if it actually has data
                        // ->visible(fn ($record) => !blank($record?->content)),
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
            'index' => ListContactInquiries::route('/'),
        ];
    }
}
