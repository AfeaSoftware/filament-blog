<?php

declare(strict_types=1);

namespace Afea\Cms\Blog\Filament\Resources\BlogPosts\Pages;

use Afea\Cms\Blog\Filament\Resources\BlogPosts\BlogPostResource;
use Afea\Cms\Core\Concerns\InteractsWithSeoForm;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBlogPost extends EditRecord
{
    use InteractsWithSeoForm;

    protected static string $resource = BlogPostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
