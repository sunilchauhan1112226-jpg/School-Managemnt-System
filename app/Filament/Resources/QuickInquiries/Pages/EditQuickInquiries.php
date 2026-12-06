<?php

namespace App\Filament\Resources\QuickInquiries\Pages;

use App\Filament\Resources\QuickInquiries\QuickInquiriesResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditQuickInquiries extends EditRecord
{
    protected static string $resource = QuickInquiriesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
