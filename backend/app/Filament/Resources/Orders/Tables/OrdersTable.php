<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Filament\Support\MoneyInput;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('number')->label('رقم الطلب')->searchable()->weight('bold'),
                TextColumn::make('created_at')->label('التاريخ')->dateTime('j M Y، g:i a')->sortable(),
                TextColumn::make('customer_name')->label('العميل')->searchable()
                    ->description(fn ($record) => $record->customer_phone),
                TextColumn::make('region')->label('المنطقة')->description(fn ($record) => config("store.countries.{$record->country}.flag")),
                MoneyInput::column('total', 'الإجمالي', 'currency')->sortable(),
                TextColumn::make('payment_method')->label('الدفع')
                    ->formatStateUsing(fn ($state, $record) => $record->paymentLabel())->limit(22),
                TextColumn::make('payment_status')->label('حالة الدفع')->badge(),
                TextColumn::make('status')->label('حالة الطلب')->badge(),
            ])
            ->filters([
                SelectFilter::make('status')->label('حالة الطلب')->options(OrderStatus::class),
                SelectFilter::make('payment_status')->label('حالة الدفع')->options(PaymentStatus::class),
                SelectFilter::make('country')->label('الدولة')
                    ->options(collect(config('store.countries'))->map(fn ($c) => $c['name'])->all()),
                SelectFilter::make('payment_method')->label('طريقة الدفع')
                    ->options(collect(config('payments.methods'))->map(fn ($m) => $m['label'])->all()),
            ])
            ->recordActions([
                EditAction::make()->label('فتح'),
            ]);
    }
}
