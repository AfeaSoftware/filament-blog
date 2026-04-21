<?php

declare(strict_types=1);

namespace Afea\Cms\Blog\Filament;

use Afea\Cms\Blog\Filament\Resources\BlogPosts\BlogPostResource;
use Afea\Cms\Blog\Filament\Resources\Categories\CategoryResource;
use Afea\Cms\Blog\Filament\Resources\Tags\TagResource;
use Afea\Cms\Core\Filament\Plugins\BaseCmsPlugin;
use Filament\Panel;

final class BlogPlugin extends BaseCmsPlugin
{
    public function id(): string
    {
        return 'blog';
    }

    public function label(): string
    {
        return 'Blog';
    }

    public function installCommand(): string
    {
        return 'afea:install:blog';
    }

    public function register(Panel $panel): void
    {
        $this->resources = [
            BlogPostResource::class,
            CategoryResource::class,
            TagResource::class,
        ];

        parent::register($panel);
    }
}
