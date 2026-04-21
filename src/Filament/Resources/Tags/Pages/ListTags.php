<?php

declare(strict_types=1);

namespace Afea\Cms\Blog\Filament\Resources\Tags\Pages;

use Afea\Cms\Blog\Filament\Resources\Tags\TagResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTags extends ListRecords
{
    protected static string $resource = TagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
