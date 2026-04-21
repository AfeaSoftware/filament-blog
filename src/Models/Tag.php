<?php

declare(strict_types=1);

namespace Afea\Cms\Blog\Models;

use Afea\Cms\Core\Concerns\HasSeo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    use HasSeo;

    protected $fillable = [
        'name',
    ];

    public function blogPosts(): BelongsToMany
    {
        /** @var class-string<BlogPost> $postClass */
        $postClass = config('afea-blog.models.blog_post', BlogPost::class);

        return $this->belongsToMany($postClass, 'blog_post_tags');
    }
}
