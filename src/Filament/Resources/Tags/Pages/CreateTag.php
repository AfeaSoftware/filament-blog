<?php

declare(strict_types=1);

namespace Afea\Cms\Blog\Filament\Resources\Tags\Pages;

use Afea\Cms\Blog\Filament\Resources\Tags\TagResource;
use Afea\Cms\Core\Concerns\InteractsWithSeoForm;
use Filament\Resources\Pages\CreateRecord;

class CreateTag extends CreateRecord
{
    use InteractsWithSeoForm;

    protected static string $resource = TagResource::class;
}
