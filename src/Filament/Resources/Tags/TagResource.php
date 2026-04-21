<?php

declare(strict_types=1);

namespace Afea\Cms\Blog\Filament\Resources\Tags;

use Afea\Cms\Blog\Filament\Resources\Tags\Pages\CreateTag;
use Afea\Cms\Blog\Filament\Resources\Tags\Pages\EditTag;
use Afea\Cms\Blog\Filament\Resources\Tags\Pages\ListTags;
use Afea\Cms\Blog\Models\Tag;
use Afea\Cms\Core\Filament\Schemas\SeoSchema;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class TagResource extends Resource
{
    public static function getModel(): string
    {
        /** @var class-string<Tag> */
        return config('afea-blog.models.tag', Tag::class);
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    public static function getNavigationLabel(): string
    {
        return __('afea-blog::tag.navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('afea-blog::tag.model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('afea-blog::tag.plural_model_label');
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return config('afea-blog.filament.navigation_group', 'Content');
    }

    public static function getNavigationSort(): ?int
    {
        return (int) config('afea-blog.filament.navigation_sort', 20) + 2;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return (bool) config('afea-blog.filament.tags_in_navigation', false);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('afea-blog::tag.basic_section'))
                ->schema([
                    TextInput::make('name')
                        ->label(__('afea-blog::tag.name'))
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function ($state, callable $set, $get): void {
                            if (empty($get('seo_slug'))) {
                                $set('seo_slug', Str::slug((string) $state));
                            }
                        }),
                ]),

            Section::make(__('afea-cms::seo.section'))
                ->schema(SeoSchema::make())
                ->collapsible(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('afea-blog::tag.name'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('blog_posts_count')
                    ->label(__('afea-blog::tag.posts_count'))
                    ->counts('blogPosts')
                    ->sortable(),
            ])
            ->recordActions([
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTags::route('/'),
            'create' => CreateTag::route('/create'),
            'edit' => EditTag::route('/{record}/edit'),
        ];
    }
}
