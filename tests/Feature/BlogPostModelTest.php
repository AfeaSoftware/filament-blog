<?php

declare(strict_types=1);

use Afea\Cms\Blog\Models\BlogPost;
use Afea\Cms\Blog\Models\Category;
use Afea\Cms\Blog\Models\Tag;
use Afea\Cms\Blog\Tests\Fixtures\Models\TestUser;
use Afea\Cms\Core\Models\SeoMetadata;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

it('creates a post with category, author and tags', function (): void {
    $author = TestUser::create(['name' => 'Ahmet']);
    $category = Category::create(['name' => 'News']);
    $tag = Tag::create(['name' => 'Laravel']);

    $post = BlogPost::create([
        'title' => 'Hello world',
        'content' => 'Body',
        'category_id' => $category->id,
        'user_id' => $author->id,
        'published_at' => now(),
        'is_active' => true,
    ]);

    $post->tags()->attach($tag);

    expect($post->fresh()->category->name)->toBe('News')
        ->and($post->fresh()->author->name)->toBe('Ahmet')
        ->and($post->fresh()->tags)->toHaveCount(1);
});

it('attaches seo metadata via HasSeo', function (): void {
    $post = BlogPost::create(['title' => 'X']);

    $post->seo()->create(['slug' => 'x', 'noindex' => false]);

    expect($post->fresh()->seo->slug)->toBe('x');
});

it('cascades seo deletion when the post is deleted', function (): void {
    $post = BlogPost::create(['title' => 'X']);
    $post->seo()->create(['slug' => 'x', 'noindex' => false]);

    $post->delete();

    expect(SeoMetadata::query()->count())->toBe(0);
});

it('computes reading time from content', function (): void {
    $words = str_repeat('word ', 400);
    $post = BlogPost::create(['title' => 'X', 'content' => $words]);

    expect($post->reading_time)->toBe(2);
});

it('exposes a published scope', function (): void {
    BlogPost::create(['title' => 'Draft', 'is_active' => false]);
    BlogPost::create(['title' => 'Future', 'is_active' => true, 'published_at' => now()->addDay()]);
    BlogPost::create(['title' => 'Live', 'is_active' => true, 'published_at' => now()->subDay()]);

    expect(BlogPost::query()->published()->count())->toBe(1);
});

it('resolves configurable models', function (): void {
    config(['afea-blog.models.category' => Category::class]);

    $post = BlogPost::create(['title' => 'X']);

    expect($post->category())->toBeInstanceOf(BelongsTo::class);
});
