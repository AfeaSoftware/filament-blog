<?php

declare(strict_types=1);

namespace Afea\Cms\Blog\Console\Commands;

use Afea\Cms\Core\Enums\RoutingStrategy;
use Illuminate\Console\Command;

use function Laravel\Prompts\confirm;
use function Laravel\Prompts\info;
use function Laravel\Prompts\select;
use function Laravel\Prompts\text;
use function Laravel\Prompts\warning;

/**
 * Idempotent installer for `afea/filament-blog`. Publishes the config and
 * runs the migrations. Prompts for routing strategy + prefix on first run;
 * subsequent runs leave existing configuration untouched unless `--force`
 * is passed.
 */
final class InstallBlogCommand extends Command
{
    protected $signature = 'afea:install:blog
                            {--force : Overwrite existing configuration files}
                            {--no-migrate : Skip running database migrations}
                            {--routing= : Routing strategy (slug|resource|localized)}
                            {--prefix= : URL prefix for the blog (resource/localized only)}';

    protected $description = 'Publish and install the Afea Filament Blog module.';

    public function handle(): int
    {
        info('Installing afea/filament-blog...');

        $this->publishConfig();
        $this->publishTranslations();
        $this->publishViews();

        if (! $this->option('no-migrate')) {
            $this->runMigrations();
        }

        $this->announceNextSteps();

        info('Blog module installed.');

        return self::SUCCESS;
    }

    private function publishConfig(): void
    {
        $configPath = config_path('afea-blog.php');
        $force = (bool) $this->option('force');

        if (file_exists($configPath) && ! $force) {
            warning('config/afea-blog.php already exists — skipped. Use --force to overwrite.');

            return;
        }

        $strategy = (string) ($this->option('routing') ?? select(
            'Routing strategy',
            options: [
                'slug' => 'slug — /{slug}',
                'resource' => 'resource — /{prefix}/{slug}',
                'localized' => 'localized — /{locale}/{prefix}/{slug}',
            ],
            default: 'resource',
        ));

        RoutingStrategy::from($strategy);

        $prefix = 'blog';
        if (in_array($strategy, ['resource', 'localized'], true)) {
            $prefix = (string) ($this->option('prefix') ?? text(
                'URL prefix',
                default: 'blog',
                required: true,
            ));
        }

        $this->callSilent('vendor:publish', [
            '--tag' => 'afea-blog-config',
            '--force' => $force,
        ]);

        if (file_exists($configPath)) {
            $contents = (string) file_get_contents($configPath);
            $contents = preg_replace(
                "/'routing_strategy'\s*=>\s*env\('AFEA_BLOG_ROUTING_STRATEGY',\s*'\w+'\)/",
                "'routing_strategy' => env('AFEA_BLOG_ROUTING_STRATEGY', '{$strategy}')",
                $contents
            );
            $contents = preg_replace(
                "/'prefix'\s*=>\s*env\('AFEA_BLOG_PREFIX',\s*'\w+'\)/",
                "'prefix' => env('AFEA_BLOG_PREFIX', '{$prefix}')",
                $contents
            );
            file_put_contents($configPath, $contents);
        }

        info("Published config/afea-blog.php (routing={$strategy}, prefix={$prefix}).");
    }

    private function publishTranslations(): void
    {
        $this->callSilent('vendor:publish', [
            '--tag' => 'afea-blog-translations',
            '--force' => (bool) $this->option('force'),
        ]);

        info('Published translations.');
    }

    private function publishViews(): void
    {
        if (! confirm('Publish blog views to your application?', default: false)) {
            return;
        }

        $this->callSilent('vendor:publish', [
            '--tag' => 'afea-blog-views',
            '--force' => (bool) $this->option('force'),
        ]);

        info('Published views to resources/views/vendor/afea-blog.');
    }

    private function runMigrations(): void
    {
        if (! confirm('Run blog migrations now?', default: true)) {
            warning('Skipped migrations. Run `php artisan migrate` later.');

            return;
        }

        $this->call('migrate', ['--force' => true]);
    }

    private function announceNextSteps(): void
    {
        $this->newLine();
        $this->line('  Next steps:');
        $this->line('    1. Register the plugin in your Filament panel:');
        $this->line('       ->plugin(\\Afea\\Cms\\Blog\\Filament\\BlogPlugin::make())');
        $this->line('    2. Ensure your layout exposes a `content` section for the shipped views,');
        $this->line('       or publish them (`--tag=afea-blog-views`) and customize.');
        $this->newLine();
    }
}
