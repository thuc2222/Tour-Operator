<?php

namespace App\Filament\Resources\TourEstimationResource\Pages;

use App\Filament\Resources\TourEstimationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTourEstimations extends ListRecords
{
    protected static string $resource = TourEstimationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
