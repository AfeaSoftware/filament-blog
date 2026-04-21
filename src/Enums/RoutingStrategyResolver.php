<?php

declare(strict_types=1);

namespace Afea\Cms\Blog\Enums;

use Afea\Cms\Core\Enums\RoutingStrategy;

/**
 * Memoizes the resolved blog routing strategy + prefix so the `blog.url()`
 * helper and model route key calculations agree with the registered routes.
 */
final class RoutingStrategyResolver
{
    private static ?RoutingStrategy $strategy = null;

    private static ?string $prefix = null;

    public static function remember(RoutingStrategy $strategy, string $prefix): void
    {
        self::$strategy = $strategy;
        self::$prefix = $prefix;
    }

    public static function strategy(): RoutingStrategy
    {
        return self::$strategy ?? RoutingStrategy::tryFrom(
            (string) config('afea-blog.routing_strategy', 'resource')
        ) ?? RoutingStrategy::default();
    }

    public static function prefix(): string
    {
        return self::$prefix ?? (string) config('afea-blog.prefix', 'blog');
    }

    public static function reset(): void
    {
        self::$strategy = null;
        self::$prefix = null;
    }
}
