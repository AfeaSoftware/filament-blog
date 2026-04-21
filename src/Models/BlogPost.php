<?php

declare(strict_types=1);

namespace Afea\Cms\Blog\Models;

use Afea\Cms\Blog\Enums\RoutingStrategyResolver;
use Afea\Cms\Core\Concerns\HasForms;
use Afea\Cms\Core\Concerns\HasSeo;
use Afea\Cms\Core\Enums\RoutingStrategy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class BlogPost extends Model implements HasMedia
{
    use HasForms;
    use HasSeo;
    use InteractsWithMedia;

    protected $fillable = [
        'category_id',
        'user_id',
        'title',
        'content',
        'thumbnail_image_alt',
        'published_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        /** @var class-string<Category> $categoryClass */
        $categoryClass = config('afea-blog.models.category', Category::class);

        return $this->belongsTo($categoryClass);
    }

    public function author(): BelongsTo
    {
        /** @var class-string<Model> $userClass */
        $userClass = config('afea-blog.user_model', 'App\\Models\\User');

        return $this->belongsTo($userClass, 'user_id');
    }

    public function tags(): BelongsToMany
    {
        /** @var class-string<Tag> $tagClass */
        $tagClass = config('afea-blog.models.tag', Tag::class);

        return $this->belongsToMany($tagClass, 'blog_post_tags');
    }

    public function registerMediaCollections(): void
    {
        $collection = (string) config('afea-blog.media.thumbnail_collection', 'blog-posts/thumbnails');

        $media = $this->addMediaCollection($collection)->singleFile();

        if ($disk = config('afea-blog.media.disk')) {
            $media->useDisk((string) $disk);
        }
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $collection = (string) config('afea-blog.media.thumbnail_collection', 'blog-posts/thumbnails');
        [$previewWidth, $previewHeight] = config('afea-blog.media.preview_size', [300, 300]);

        $this->addMediaConversion('preview')
            ->fit(Fit::Contain, (int) $previewWidth, (int) $previewHeight)
            ->format('webp')
            ->performOnCollections($collection)
            ->nonQueued();

        $this->addMediaConversion('webp')
            ->format('webp')
            ->performOnCollections($collection)
            ->nonQueued();
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function getReadingTimeAttribute(): int
    {
        $wordCount = str_word_count(strip_tags((string) $this->content));

        return (int) max(1, ceil($wordCount / 200));
    }

    public function publicUrl(?string $locale = null): ?string
    {
        $slug = $this->seo?->slug;

        if ($slug === null) {
            return null;
        }

        $strategy = RoutingStrategyResolver::strategy();
        $prefix = RoutingStrategyResolver::prefix();

        return match ($strategy) {
            RoutingStrategy::Slug => url('/'.$slug),
            RoutingStrategy::Resource => url('/'.$prefix.'/'.$slug),
            RoutingStrategy::Localized => url('/'.($locale ?? app()->getLocale()).'/'.$prefix.'/'.$slug),
        };
    }
}
