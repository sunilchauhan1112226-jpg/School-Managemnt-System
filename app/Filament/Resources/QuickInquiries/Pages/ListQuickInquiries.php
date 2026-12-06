<?php

namespace App\Filament\Resources\QuickInquiries\Pages;

use App\Filament\Resources\QuickInquiries\QuickInquiriesResource;
use Filament\Resources\Pages\ListRecords;

class ListQuickInquiries extends ListRecords
{
    protected static string $resource = QuickInquiriesResource::class;

    protected function getHeaderActions(): array
    {
        return [

        ];
    }
}
