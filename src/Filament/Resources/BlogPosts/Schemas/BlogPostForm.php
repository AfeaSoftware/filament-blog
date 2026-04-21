<?php

declare(strict_types=1);

namespace Afea\Cms\Blog\Filament\Resources\BlogPosts\Schemas;

use Afea\Cms\Blog\Models\Category;
use Afea\Cms\Blog\Models\Tag;
use Afea\Cms\Core\Filament\Schemas\SeoSchema;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

final class BlogPostForm
{
    public static function configure(Schema $schema): Schema
    {
        $categoryClass = config('afea-blog.models.category', Category::class);
        $tagClass = config('afea-blog.models.tag', Tag::class);
        $userClass = config('afea-blog.user_model', 'App\\Models\\User');
        $mediaCollection = (string) config('afea-blog.media.thumbnail_collection', 'blog-posts/thumbnails');

        return $schema->components([
            Grid::make(12)->schema([
                Group::make([
                    Section::make(__('afea-blog::blog.basic_section'))
                        ->description(__('afea-blog::blog.basic_section_description'))
                        ->schema([
                            TextInput::make('title')
                                ->label(__('afea-blog::blog.title'))
                                ->maxLength(255)
                                ->required()
                                ->columnSpanFull()
                                ->live(onBlur: true)
                                ->afterStateUpdated(function ($state, callable $set, $get): void {
                                    if (empty($get('seo_slug'))) {
                                        $set('seo_slug', Str::slug((string) $state));
                                    }
                                }),

                            Select::make('category_id')
                                ->label(__('afea-blog::blog.category'))
                                ->relationship('category', 'name')
                                ->options(fn () => $categoryClass::query()->pluck('name', 'id'))
                                ->preload()
                                ->searchable()
                                ->native(false),

                            Select::make('user_id')
                                ->label(__('afea-blog::blog.author'))
                                ->options(fn () => class_exists($userClass)
                                    ? $userClass::query()->pluck('name', 'id')
                                    : collect())
                                ->searchable()
                                ->required(),

                            Select::make('tags')
                                ->label(__('afea-blog::blog.tags'))
                                ->relationship('tags', 'name')
                                ->options(fn () => $tagClass::query()->pluck('name', 'id'))
                                ->preload()
                                ->searchable()
                                ->multiple()
                                ->columnSpanFull(),
                        ])
                        ->columns()
                        ->columnSpanFull()
                        ->collapsible(),

                    Section::make(__('afea-blog::blog.content_section'))
                        ->description(__('afea-blog::blog.content_section_description'))
                        ->schema([
                            RichEditor::make('content')
                                ->label(__('afea-blog::blog.content'))
                                ->toolbarButtons([
                                    ['bold', 'italic', 'underline', 'strike', 'link'],
                                    ['h1', 'h2', 'h3'],
                                    ['blockquote', 'bulletList', 'orderedList'],
                                    ['customBlocks'],
                                    ['undo', 'redo'],
                                ])
                                ->customBlocks((array) config('afea-cms.rich_content.blocks', []))
                                ->activePanel('customBlocks'),
                        ])
                        ->collapsible(),

                    Section::make(__('afea-cms::seo.section'))
                        ->description(__('afea-cms::seo.description'))
                        ->schema(SeoSchema::make())
                        ->collapsible(),
                ])->columnSpan(['sm' => 12, 'md' => 8]),

                Group::make([
                    Section::make(__('afea-blog::blog.meta_section'))->schema([
                        SpatieMediaLibraryFileUpload::make('thumbnail_image')
                            ->label(__('afea-blog::blog.thumbnail'))
                            ->collection($mediaCollection)
                            ->image(),

                        TextInput::make('thumbnail_image_alt')
                            ->label(__('afea-blog::blog.thumbnail_alt'))
                            ->maxLength(255),

                        DateTimePicker::make('published_at')
                            ->label(__('afea-blog::blog.published_at'))
                            ->seconds(false)
                            ->default(now())
                            ->native(false)
                            ->required(),

                        Toggle::make('is_active')
                            ->label(__('afea-blog::blog.is_active'))
                            ->default(true),
                    ]),
                ])->columnSpan(['sm' => 12, 'md' => 4]),
            ])->columnSpanFull(),
        ]);
    }
}
