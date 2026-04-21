@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-12">
        <h1 class="text-4xl font-bold mb-8">{{ __('afea-blog::blog.plural_model_label') }}</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($posts as $post)
                <article class="border rounded-lg overflow-hidden">
                    @if ($thumbnail = $post->getFirstMediaUrl(config('afea-blog.media.thumbnail_collection'), 'preview'))
                        <img src="{{ $thumbnail }}" alt="{{ $post->thumbnail_image_alt ?? $post->title }}" class="w-full h-48 object-cover">
                    @endif

                    <div class="p-4">
                        <h2 class="text-xl font-semibold mb-2">
                            <a href="{{ $post->publicUrl() }}">{{ $post->title }}</a>
                        </h2>

                        @if ($post->category)
                            <p class="text-sm text-gray-500 mb-2">{{ $post->category->name }}</p>
                        @endif

                        <p class="text-sm text-gray-600">
                            {{ $post->published_at?->translatedFormat('d F Y') }}
                            · {{ $post->reading_time }} {{ __('afea-blog::blog.minutes') }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    </div>
@endsection
