<?php

declare(strict_types=1);

namespace Afea\Cms\Blog\Models;

use Afea\Cms\Core\Concerns\HasSeo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasSeo;

    protected $fillable = [
        'name',
    ];

    public function blogPosts(): HasMany
    {
        /** @var class-string<BlogPost> $postClass */
        $postClass = config('afea-blog.models.blog_post', BlogPost::class);

        return $this->hasMany($postClass);
    }
}
