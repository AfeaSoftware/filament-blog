<?php

declare(strict_types=1);

namespace Afea\Cms\Blog\Filament\Resources\Categories\Pages;

use Afea\Cms\Blog\Filament\Resources\Categories\CategoryResource;
use Afea\Cms\Core\Concerns\InteractsWithSeoForm;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCategory extends EditRecord
{
    use InteractsWithSeoForm;

    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
