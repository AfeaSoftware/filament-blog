<?php

declare(strict_types=1);

namespace Afea\Cms\Blog\Tests;

use Afea\Cms\Blog\AfeaFilamentBlogServiceProvider;
use Afea\Cms\Blog\Enums\RoutingStrategyResolver;
use Afea\Cms\Blog\Tests\Fixtures\Models\TestUser;
use Afea\Cms\Core\AfeaCmsCoreServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Orchestra\Testbench\TestCase as BaseTestCase;
use Spatie\MediaLibrary\MediaLibraryServiceProvider;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->loadMigrationsFrom(__DIR__.'/Fixtures/migrations');
    }

    protected function tearDown(): void
    {
        RoutingStrategyResolver::reset();

        parent::tearDown();
    }

    protected function getPackageProviders($app): array
    {
        return [
            MediaLibraryServiceProvider::class,
            AfeaCmsCoreServiceProvider::class,
            AfeaFilamentBlogServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(random_bytes(32)));
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]);

        $app['config']->set('cache.default', 'array');
        $app['config']->set('view.paths', [__DIR__.'/Fixtures/views']);
        $app['config']->set('afea-blog.user_model', TestUser::class);
    }
}
