<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Support\MoneyInput;
use App\Models\Order;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestOrders extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'أحدث الطلبات';

    public function table(Table $table): Table
    {
        return $table
            ->query(Order::query()->latest()->limit(8))
            ->paginated(false)
            ->recordUrl(fn (Order $record) => OrderResource::getUrl('edit', ['record' => $record]))
            ->columns([
                TextColumn::make('number')->label('رقم الطلب')->weight('bold'),
                TextColumn::make('created_at')->label('التاريخ')->since(),
                TextColumn::make('customer_name')->label('العميل'),
                MoneyInput::column('total', 'الإجمالي', 'currency'),
                TextColumn::make('payment_status')->label('الدفع')->badge(),
                TextColumn::make('status')->label('الحالة')->badge(),
            ]);
    }
}
