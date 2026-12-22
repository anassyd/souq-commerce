<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Filament\Support\MoneyInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('بيانات المنتج')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')->label('اسم المنتج')->required()->maxLength(255)->columnSpanFull(),
                        Select::make('category_id')->label('القسم')->relationship('category', 'name')->searchable()->preload()->required(),
                        TextInput::make('brand')->label('الماركة')->maxLength(255),
                        Textarea::make('description')->label('الوصف')->rows(5)->columnSpanFull(),
                        FileUpload::make('images')
                            ->label('الصور')
                            ->helperText('أول صورة هي اللي بتظهر في كارت المنتج. اسحب الصور عشان ترتبها.')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->maxFiles(8)
                            ->maxSize(4096)
                            ->disk('public')
                            ->directory('products')
                            ->imageEditor()
                            ->columnSpanFull(),
                    ]),

                Section::make('السعر والمخزون')
                    ->columnSpan(1)
                    ->schema([
                        MoneyInput::make('price', 'السعر')->required(),
                        MoneyInput::make('compare_at_price', 'السعر قبل الخصم')
                            ->helperText('سيبه فاضي لو مفيش خصم. لازم يكون أكبر من السعر.')
                            ->gt('price'),
                        TextInput::make('stock')->label('الكمية في المخزون')->numeric()->minValue(0)->required()->default(0),
                        TextInput::make('sku')->label('كود المنتج (SKU)')->unique(ignoreRecord: true)->maxLength(100),
                        TextInput::make('slug')
                            ->label('رابط المنتج')
                            ->helperText('بيتعمل تلقائي من الاسم لو سبته فاضي.')
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Toggle::make('is_active')->label('ظاهر في المتجر')->default(true),
                        Toggle::make('is_featured')->label('منتج مميز')->helperText('بيظهر في «الأعلى تقييمًا» في الرئيسية.'),
                    ]),
            ]);
    }
}
