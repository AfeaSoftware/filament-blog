<?php

declare(strict_types=1);

namespace Afea\Cms\Blog\Filament\Resources\Tags\Pages;

use Afea\Cms\Blog\Filament\Resources\Tags\TagResource;
use Afea\Cms\Core\Concerns\InteractsWithSeoForm;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTag extends EditRecord
{
    use InteractsWithSeoForm;

    protected static string $resource = TagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
