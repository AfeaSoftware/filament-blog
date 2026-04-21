<?php

declare(strict_types=1);

namespace Afea\Cms\Blog\Filament\Resources\Categories\Pages;

use Afea\Cms\Blog\Filament\Resources\Categories\CategoryResource;
use Afea\Cms\Core\Concerns\InteractsWithSeoForm;
use Filament\Resources\Pages\CreateRecord;

class CreateCategory extends CreateRecord
{
    use InteractsWithSeoForm;

    protected static string $resource = CategoryResource::class;
}
