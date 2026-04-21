<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_posts', function (Blueprint $table): void {
            $table->id();

            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->nullOnDelete();

            $table->unsignedBigInteger('user_id')->nullable();

            $table->string('title');
            $table->longText('content')->nullable();
            $table->string('thumbnail_image_alt')->nullable();

            $table->timestamp('published_at')->nullable();
            $table->boolean('is_active')->default(false);

            $table->timestamps();

            $table->index('published_at');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_posts');
    }
};
