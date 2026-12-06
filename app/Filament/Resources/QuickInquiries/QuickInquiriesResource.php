<?php

namespace App\Filament\Resources\QuickInquiries;

use App\Filament\Resources\QuickInquiries\Pages\ListQuickInquiries;
use App\Filament\Resources\QuickInquiries\Schemas\QuickInquiriesForm;
use App\Filament\Resources\QuickInquiries\Tables\QuickInquiriesTable;
use App\Models\QuickInquiries;
use App\Models\QuickInquiry;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class QuickInquiriesResource extends Resource
{

    protected static ?string $model = QuickInquiry::class;

    protected static string|UnitEnum|null $navigationGroup = 'Inquiries';


    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBellAlert;

    protected static ?string $recordTitleAttribute = 'name';

    // 🔒 1. Globally disable creation in the admin panel
    public static function canCreate(): bool
    {
        return false;
    }

    // 🔒 2. Globally disable editing in the admin panel
    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return QuickInquiriesForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return QuickInquiriesTable::configure($table)
            ->recordActions([
                ViewAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListQuickInquiries::route('/'),
            // 'create' and 'edit' routes removed so users cannot access form creation/editing pages
        ];
    }
}
