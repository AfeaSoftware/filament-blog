<?php

declare(strict_types=1);

namespace Afea\Cms\Blog\Filament\Resources\BlogPosts\Pages;

use Afea\Cms\Blog\Filament\Resources\BlogPosts\BlogPostResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBlogPosts extends ListRecords
{
    protected static string $resource = BlogPostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
