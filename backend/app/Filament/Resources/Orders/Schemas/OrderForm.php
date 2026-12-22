<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use Filament\Forms\Components\Select;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('المنتجات')
                    ->columnSpan(2)
                    ->schema([
                        RepeatableEntry::make('items')
                            ->hiddenLabel()
                            ->columns(4)
                            ->schema([
                                ImageEntry::make('image')->hiddenLabel()->disk('public')->imageSize(56),
                                TextEntry::make('name')->label('المنتج'),
                                TextEntry::make('quantity')->label('الكمية'),
                                TextEntry::make('total')->label('الإجمالي')
                                    ->formatStateUsing(fn ($state, $record) => $record->order->money($state)),
                            ]),
                        Section::make()->columns(3)->schema([
                            TextEntry::make('subtotal')->label('المجموع')->formatStateUsing(fn ($state, $record) => $record->money($state)),
                            TextEntry::make('shipping')->label('الشحن')->formatStateUsing(fn ($state, $record) => $state ? $record->money($state) : 'مجاني'),
                            TextEntry::make('total')->label('الإجمالي')->weight('bold')->formatStateUsing(fn ($state, $record) => $record->money($state)),
                        ]),
                    ]),

                Section::make('الحالة')
                    ->columnSpan(1)
                    ->schema([
                        Select::make('status')->label('حالة الطلب')->options(OrderStatus::class)->required()
                            ->helperText('الإلغاء بيرجّع المنتجات للمخزون.'),
                        Select::make('payment_status')->label('حالة الدفع')->options(PaymentStatus::class)->required(),
                        TextEntry::make('payment_method')->label('طريقة الدفع')->formatStateUsing(fn ($state, $record) => $record->paymentLabel()),
                        TextEntry::make('payment_reference')->label('الرقم المرجعي')->placeholder('—')->copyable(),
                        TextEntry::make('paid_at')->label('تاريخ الدفع')->dateTime('j M Y، g:i a')->placeholder('—'),
                    ]),

                Section::make('العميل والتوصيل')
                    ->columnSpanFull()
                    ->columns(3)
                    ->schema([
                        TextEntry::make('customer_name')->label('الاسم'),
                        TextEntry::make('customer_phone')->label('الموبايل')->copyable()
                            ->url(fn ($state) => 'tel:'.preg_replace('/[^\d+]/', '', $state)),
                        TextEntry::make('customer_email')->label('الإيميل')->placeholder('—')->copyable(),
                        TextEntry::make('country')->label('الدولة')->formatStateUsing(fn ($state) => config("store.countries.$state.name")),
                        TextEntry::make('region')->label('المنطقة'),
                        TextEntry::make('city')->label('المدينة'),
                        TextEntry::make('address')->label('العنوان')->columnSpan(2),
                        TextEntry::make('user.email')->label('حساب العميل')->placeholder('زائر'),
                        TextEntry::make('notes')->label('ملاحظات العميل')->placeholder('—')->columnSpanFull(),
                    ]),
            ]);
    }
}
