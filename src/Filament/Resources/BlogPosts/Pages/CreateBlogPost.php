<?php

declare(strict_types=1);

namespace Afea\Cms\Blog\Filament\Resources\BlogPosts\Pages;

use Afea\Cms\Blog\Filament\Resources\BlogPosts\BlogPostResource;
use Afea\Cms\Core\Concerns\InteractsWithSeoForm;
use Filament\Resources\Pages\CreateRecord;

class CreateBlogPost extends CreateRecord
{
    use InteractsWithSeoForm;

    protected static string $resource = BlogPostResource::class;
}
