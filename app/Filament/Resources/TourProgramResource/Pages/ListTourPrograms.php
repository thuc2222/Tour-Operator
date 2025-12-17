<?php

namespace App\Filament\Resources\TourProgramResource\Pages;

use App\Filament\Resources\TourProgramResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTourPrograms extends ListRecords
{
    protected static string $resource = TourProgramResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
