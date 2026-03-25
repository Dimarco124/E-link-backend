<?php

namespace App\Filament\Resources\TrainingTrackResource\Pages;

use App\Filament\Resources\TrainingTrackResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTrainingTracks extends ListRecords
{
    protected static string $resource = TrainingTrackResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
