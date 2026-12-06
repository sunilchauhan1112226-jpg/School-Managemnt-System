<?php

namespace App\Filament\Resources\Accountreqs\Pages;

use App\Filament\Resources\Accountreqs\AccountreqResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAccountreq extends EditRecord
{
    protected static string $resource = AccountreqResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
