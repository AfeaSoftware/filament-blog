<?php

declare(strict_types=1);

namespace Afea\Cms\Blog;

use Afea\Cms\Blog\Console\Commands\InstallBlogCommand;
use Afea\Cms\Blog\Enums\RoutingStrategyResolver;
use Afea\Cms\Core\Enums\RoutingStrategy;
use Afea\Cms\Core\Routing\RouteRegistrar;
use Illuminate\Support\ServiceProvider;

final class AfeaFilamentBlogServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/afea-blog.php',
            'afea-blog'
        );
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'afea-blog');
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'afea-blog');

        $this->registerPublicRoutes();

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/afea-blog.php' => config_path('afea-blog.php'),
            ], 'afea-blog-config');

            $this->publishes([
                __DIR__.'/../database/migrations' => database_path('migrations'),
            ], 'afea-blog-migrations');

            $this->publishes([
                __DIR__.'/../resources/views' => resource_path('views/vendor/afea-blog'),
            ], 'afea-blog-views');

            $this->publishes([
                __DIR__.'/../resources/lang' => $this->app->langPath('vendor/afea-blog'),
            ], 'afea-blog-translations');

            $this->commands([
                InstallBlogCommand::class,
            ]);
        }
    }

    private function registerPublicRoutes(): void
    {
        $strategyValue = (string) config('afea-blog.routing_strategy', RoutingStrategy::default()->value);
        $strategy = RoutingStrategy::tryFrom($strategyValue) ?? RoutingStrategy::default();

        $controller = (string) config('afea-blog.controller');
        $prefix = (string) config('afea-blog.prefix', 'blog');
        $middleware = (array) config('afea-blog.middleware', ['web']);
        $localePattern = (string) config('afea-blog.locale_pattern', '[a-z]{2}');

        RouteRegistrar::register(
            strategy: $strategy,
            prefix: $prefix,
            slugHandler: [$controller, 'show'],
            indexHandler: [$controller, 'index'],
            middleware: $middleware,
            localePattern: $localePattern,
        );

        RoutingStrategyResolver::remember($strategy, $prefix);
    }
}
