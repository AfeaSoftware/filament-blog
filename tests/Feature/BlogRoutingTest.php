<?php

declare(strict_types=1);

use Afea\Cms\Blog\AfeaFilamentBlogServiceProvider;
use Afea\Cms\Blog\Models\BlogPost;
use Afea\Cms\Blog\Models\Category;
use Afea\Cms\Core\Enums\RoutingStrategy;
use Illuminate\Support\Facades\Route;

it('registers blog.show under the configured prefix (resource strategy)', function (): void {
    expect(Route::getRoutes()->getByName('blog.show'))->not->toBeNull()
        ->and(Route::getRoutes()->getByName('blog.show')->uri())->toBe('blog/{slug}');
});

it('returns 404 for unknown slugs', function (): void {
    $this->get('/blog/nonexistent')->assertNotFound();
});

it('resolves a post by slug and renders the show view', function (): void {
    $category = Category::create(['name' => 'News']);
    $post = BlogPost::create([
        'title' => 'Hello world',
        'content' => '<p>Body</p>',
        'category_id' => $category->id,
        'published_at' => now()->subHour(),
        'is_active' => true,
    ]);
    $post->seo()->create(['slug' => 'hello-world', 'noindex' => false]);

    view()->addNamespace('layouts', __DIR__.'/../Fixtures/views');

    $response = $this->get('/blog/hello-world');

    $response->assertOk()
        ->assertSee('Hello world');
});

it('hides future-dated posts from the public route', function (): void {
    $post = BlogPost::create([
        'title' => 'Scheduled',
        'content' => 'Body',
        'published_at' => now()->addDay(),
        'is_active' => true,
    ]);
    $post->seo()->create(['slug' => 'scheduled', 'noindex' => false]);

    $this->get('/blog/scheduled')->assertNotFound();
});

it('hides inactive posts from the public route', function (): void {
    $post = BlogPost::create([
        'title' => 'Draft',
        'content' => 'Body',
        'published_at' => now(),
        'is_active' => false,
    ]);
    $post->seo()->create(['slug' => 'draft', 'noindex' => false]);

    $this->get('/blog/draft')->assertNotFound();
});

it('exposes a publicUrl() helper based on routing strategy', function (): void {
    $post = BlogPost::create(['title' => 'X']);
    $post->seo()->create(['slug' => 'x', 'noindex' => false]);

    expect($post->fresh()->publicUrl())->toContain('/blog/x');
});

it('switches to slug strategy when config changes', function (): void {
    // Strategy is resolved at provider boot — we simulate by rebooting.
    config(['afea-blog.routing_strategy' => RoutingStrategy::Slug->value]);
    app()->forgetInstance(AfeaFilamentBlogServiceProvider::class);
    app()->register(AfeaFilamentBlogServiceProvider::class, force: true);

    $post = BlogPost::create(['title' => 'X']);
    $post->seo()->create(['slug' => 'x', 'noindex' => false]);

    expect($post->fresh()->publicUrl())->toEndWith('/x');
});
