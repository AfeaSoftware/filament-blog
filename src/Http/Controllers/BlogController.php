<?php

declare(strict_types=1);

namespace Afea\Cms\Blog\Http\Controllers;

use Afea\Cms\Blog\Models\BlogPost;
use Afea\Cms\Core\Models\SeoMetadata;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Ships a minimal public front-end for the blog. Resolves a post by its SEO
 * slug and renders the configured Blade view. Consumers may override the
 * views via `afea-blog.views.*` config or swap the whole controller via
 * `afea-blog.controller`.
 */
class BlogController extends Controller
{
    public function index(Request $request): View
    {
        /** @var class-string<BlogPost> $postClass */
        $postClass = config('afea-blog.models.blog_post', BlogPost::class);

        $posts = $postClass::query()
            ->with(['seo', 'category'])
            ->published()
            ->orderByDesc('published_at')
            ->paginate(12);

        return view(
            (string) config('afea-blog.views.index', 'afea-blog::index'),
            ['posts' => $posts]
        );
    }

    public function show(Request $request, string $slug): View
    {
        $seoClass = config('afea-cms.models.seo_metadata', SeoMetadata::class);
        /** @var class-string<BlogPost> $postClass */
        $postClass = config('afea-blog.models.blog_post', BlogPost::class);

        $seo = $seoClass::query()
            ->where('seoable_type', (new $postClass)->getMorphClass())
            ->where('slug', $slug)
            ->first();

        if ($seo === null || $seo->seoable === null) {
            throw new NotFoundHttpException;
        }

        /** @var BlogPost $post */
        $post = $seo->seoable;

        if (! $post->is_active || $post->published_at?->isFuture()) {
            throw new NotFoundHttpException;
        }

        return view(
            (string) config('afea-blog.views.show', 'afea-blog::show'),
            ['post' => $post, 'seo' => $seo]
        );
    }
}
