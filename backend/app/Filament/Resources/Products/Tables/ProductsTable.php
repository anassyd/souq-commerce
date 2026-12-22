<?php

namespace App\Filament\Resources\Products\Tables;

use App\Filament\Support\MoneyInput;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                ImageColumn::make('images')->label('')->disk('public')->limit(1)->square()->imageSize(48),
                TextColumn::make('name')->label('المنتج')->searchable()->sortable()->limit(40)
                    ->description(fn ($record) => $record->brand),
                TextColumn::make('category.name')->label('القسم')->sortable(),
                MoneyInput::column('price', 'السعر')->sortable(),
                TextColumn::make('stock')->label('المخزون')->sortable()->badge()
                    ->color(fn (int $state) => match (true) {
                        $state === 0 => 'danger',
                        $state <= config('store.low_stock_threshold') => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('rating')->label('التقييم')->sortable()
                    ->formatStateUsing(fn ($state, $record) => number_format($state, 1).' ★ ('.$record->review_count.')'),
                ToggleColumn::make('is_active')->label('ظاهر'),
                ToggleColumn::make('is_featured')->label('مميز')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('sku')->label('SKU')->searchable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category')->label('القسم')->relationship('category', 'name'),
                TernaryFilter::make('is_active')->label('ظاهر في المتجر'),
                Filter::make('low_stock')->label('مخزون قليل')
                    ->query(fn (Builder $q) => $q->where('stock', '<=', config('store.low_stock_threshold'))),
                Filter::make('on_sale')->label('عليه خصم')->query(fn (Builder $q) => $q->whereNotNull('compare_at_price')),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('hide')->label('إخفاء من المتجر')->icon('heroicon-o-eye-slash')
                        ->action(fn (Collection $records) => $records->each->update(['is_active' => false])),
                    BulkAction::make('show')->label('إظهار في المتجر')->icon('heroicon-o-eye')
                        ->action(fn (Collection $records) => $records->each->update(['is_active' => true])),
                ]),
            ]);
    }
}
