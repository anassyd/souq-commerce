<?php

namespace App\Filament\Support;

use App\Support\Money;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;

/** Prices are stored in halalas; the admin types and reads whole riyals. */
class MoneyInput
{
    public static function make(string $name, string $label): TextInput
    {
        return TextInput::make($name)
            ->label($label)
            ->numeric()
            ->minValue(0)
            ->step(0.01)
            ->suffix(config('store.countries.'.config('store.default_country').'.symbol'))
            ->formatStateUsing(fn ($state) => $state === null ? null : $state / 100)
            ->dehydrateStateUsing(fn ($state) => $state === null || $state === '' ? null : (int) round($state * 100));
    }

    public static function column(string $name, string $label, ?string $currencyAttribute = null): TextColumn
    {
        return TextColumn::make($name)
            ->label($label)
            ->formatStateUsing(fn ($state, $record) => $state === null ? null
                : Money::formatCurrency((int) $state, $currencyAttribute ? $record->{$currencyAttribute} : Money::currency(config('store.default_country'))));
    }
}
