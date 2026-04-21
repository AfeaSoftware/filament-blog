<?php

declare(strict_types=1);

namespace Afea\Cms\Blog\Filament\Resources\Categories;

use Afea\Cms\Blog\Filament\Resources\Categories\Pages\CreateCategory;
use Afea\Cms\Blog\Filament\Resources\Categories\Pages\EditCategory;
use Afea\Cms\Blog\Filament\Resources\Categories\Pages\ListCategories;
use Afea\Cms\Blog\Models\Category;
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

class CategoryResource extends Resource
{
    public static function getModel(): string
    {
        /** @var class-string<Category> */
        return config('afea-blog.models.category', Category::class);
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolder;

    public static function getNavigationLabel(): string
    {
        return __('afea-blog::category.navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('afea-blog::category.model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('afea-blog::category.plural_model_label');
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return config('afea-blog.filament.navigation_group', 'Content');
    }

    public static function getNavigationSort(): ?int
    {
        return (int) config('afea-blog.filament.navigation_sort', 20) + 1;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return (bool) config('afea-blog.filament.categories_in_navigation', false);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('afea-blog::category.basic_section'))
                ->schema([
                    TextInput::make('name')
                        ->label(__('afea-blog::category.name'))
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
                    ->label(__('afea-blog::category.name'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('blog_posts_count')
                    ->label(__('afea-blog::category.posts_count'))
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
            'index' => ListCategories::route('/'),
            'create' => CreateCategory::route('/create'),
            'edit' => EditCategory::route('/{record}/edit'),
        ];
    }
}
