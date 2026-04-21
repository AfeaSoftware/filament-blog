<?php

declare(strict_types=1);

namespace Afea\Cms\Blog\Filament\Resources\BlogPosts;

use Afea\Cms\Blog\Filament\Resources\BlogPosts\Pages\CreateBlogPost;
use Afea\Cms\Blog\Filament\Resources\BlogPosts\Pages\EditBlogPost;
use Afea\Cms\Blog\Filament\Resources\BlogPosts\Pages\ListBlogPosts;
use Afea\Cms\Blog\Filament\Resources\BlogPosts\Schemas\BlogPostForm;
use Afea\Cms\Blog\Filament\Resources\BlogPosts\Tables\BlogPostsTable;
use Afea\Cms\Blog\Models\BlogPost;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class BlogPostResource extends Resource
{
    public static function getModel(): string
    {
        /** @var class-string<BlogPost> */
        return config('afea-blog.models.blog_post', BlogPost::class);
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentDuplicate;

    public static function getNavigationLabel(): string
    {
        return __('afea-blog::blog.navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('afea-blog::blog.model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('afea-blog::blog.plural_model_label');
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return config('afea-blog.filament.navigation_group', 'Content');
    }

    public static function getNavigationSort(): ?int
    {
        return (int) config('afea-blog.filament.navigation_sort', 20);
    }

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return BlogPostForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BlogPostsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBlogPosts::route('/'),
            'create' => CreateBlogPost::route('/create'),
            'edit' => EditBlogPost::route('/{record}/edit'),
        ];
    }
}
