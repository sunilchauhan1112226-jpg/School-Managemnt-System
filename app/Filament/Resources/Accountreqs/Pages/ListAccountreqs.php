<?php

namespace App\Filament\Resources\Accountreqs\Pages;

use App\Filament\Resources\Accountreqs\AccountreqResource;
use Filament\Resources\Pages\ListRecords;

class ListAccountreqs extends ListRecords
{
    protected static string $resource = AccountreqResource::class;

    protected function getHeaderActions(): array
    {
        return [

        ];
    }
}
