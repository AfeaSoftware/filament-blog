<?php

declare(strict_types=1);

namespace Afea\Cms\Blog\Filament\Resources\BlogPosts\Tables;

use Afea\Cms\Blog\Models\Category;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

final class BlogPostsTable
{
    public static function configure(Table $table): Table
    {
        $categoryClass = config('afea-blog.models.category', Category::class);

        return $table
            ->columns([
                TextColumn::make('title')
                    ->label(__('afea-blog::blog.title'))
                    ->limit(50)
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('category.name')
                    ->label(__('afea-blog::blog.category'))
                    ->badge()
                    ->color('gray')
                    ->alignCenter()
                    ->searchable()
                    ->toggleable()
                    ->sortable(),

                TextColumn::make('published_at')
                    ->label(__('afea-blog::blog.published_at'))
                    ->dateTime('d/m/Y H:i')
                    ->searchable()
                    ->toggleable()
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label(__('afea-blog::blog.is_active'))
                    ->boolean()
                    ->alignment(Alignment::Center)
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label(__('afea-blog::blog.created_at'))
                    ->dateTime()
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->label(__('afea-blog::blog.category'))
                    ->options(fn () => $categoryClass::query()->pluck('name', 'id'))
                    ->native(false),

                TernaryFilter::make('is_active')
                    ->label(__('afea-blog::blog.is_active'))
                    ->native(false),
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
            ])
            ->defaultSort('published_at', 'desc');
    }
}
