@extends('layouts.app')

@section('title', $seo->title ?? $post->title)
@section('description', $seo->description)

@push('meta')
    @if ($seo->canonical)
        <link rel="canonical" href="{{ $seo->canonical }}">
    @endif
    @if ($seo->noindex)
        <meta name="robots" content="noindex">
    @endif
    @if ($seo->keywords)
        <meta name="keywords" content="{{ $seo->keywords }}">
    @endif
@endpush

@section('content')
    <article class="container mx-auto px-4 py-12 max-w-3xl">
        <header class="mb-8">
            <h1 class="text-4xl font-bold mb-4">{{ $post->title }}</h1>

            <div class="flex items-center gap-3 text-sm text-gray-600">
                @if ($post->category)
                    <span>{{ $post->category->name }}</span>
                    <span>·</span>
                @endif
                <time datetime="{{ $post->published_at?->toIso8601String() }}">
                    {{ $post->published_at?->translatedFormat('d F Y') }}
                </time>
                <span>·</span>
                <span>{{ $post->reading_time }} {{ __('afea-blog::blog.minutes') }}</span>
            </div>
        </header>

        @if ($thumbnail = $post->getFirstMediaUrl(config('afea-blog.media.thumbnail_collection'), 'webp'))
            <img src="{{ $thumbnail }}" alt="{{ $post->thumbnail_image_alt ?? $post->title }}" class="w-full rounded-lg mb-8">
        @endif

        <div class="prose max-w-none">
            {!! $post->content !!}
        </div>

        @if ($post->tags->isNotEmpty())
            <footer class="mt-12 pt-6 border-t">
                <div class="flex gap-2">
                    @foreach ($post->tags as $tag)
                        <span class="inline-block px-3 py-1 text-sm bg-gray-100 rounded">
                            {{ $tag->name }}
                        </span>
                    @endforeach
                </div>
            </footer>
        @endif
    </article>
@endsection
