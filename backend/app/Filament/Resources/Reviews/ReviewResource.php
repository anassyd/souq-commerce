<?php

namespace App\Filament\Resources\Reviews;

use App\Filament\Resources\Reviews\Pages\EditReview;
use App\Filament\Resources\Reviews\Pages\ListReviews;
use App\Models\Review;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ReviewResource extends Resource
{
    protected static ?string $model = Review::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedStar;

    protected static ?string $modelLabel = 'تقييم';

    protected static ?string $pluralModelLabel = 'التقييمات';

    protected static ?int $navigationSort = 4;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columnSpanFull()->columns(2)->schema([
                TextInput::make('author_name')->label('الاسم')->required(),
                TextInput::make('rating')->label('التقييم')->numeric()->minValue(1)->maxValue(5)->required(),
                Textarea::make('comment')->label('التعليق')->columnSpanFull(),
                Toggle::make('is_approved')->label('ظاهر في المتجر'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('product.name')->label('المنتج')->searchable()->limit(30),
                TextColumn::make('author_name')->label('العميل')->searchable(),
                TextColumn::make('rating')->label('التقييم')->formatStateUsing(fn ($state) => str_repeat('★', $state).str_repeat('☆', 5 - $state))->color('warning'),
                TextColumn::make('comment')->label('التعليق')->limit(50)->placeholder('—'),
                TextColumn::make('created_at')->label('التاريخ')->date('j M Y')->sortable(),
                ToggleColumn::make('is_approved')->label('ظاهر'),
            ])
            ->filters([
                SelectFilter::make('rating')->label('التقييم')->options([5 => '5', 4 => '4', 3 => '3', 2 => '2', 1 => '1']),
                TernaryFilter::make('is_approved')->label('ظاهر'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([DeleteBulkAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListReviews::route('/'),
            'edit' => EditReview::route('/{record}/edit'),
        ];
    }
}
