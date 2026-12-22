<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Support\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;

class Order extends Model
{
    protected $fillable = [
        'number', 'user_id', 'status', 'payment_status', 'payment_method', 'country', 'currency',
        'exchange_rate', 'subtotal', 'shipping', 'total', 'customer_name', 'customer_phone',
        'customer_email', 'region', 'city', 'address', 'notes', 'payment_reference', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'payment_status' => PaymentStatus::class,
            'subtotal' => 'integer',
            'shipping' => 'integer',
            'total' => 'integer',
            'exchange_rate' => 'float',
            'paid_at' => 'datetime',
        ];
    }

    public static function generateNumber(): string
    {
        do {
            $number = now()->format('ymd').'-'.random_int(1000, 9999);
        } while (static::where('number', $number)->exists());

        return $number;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function money(int $amount): string
    {
        return Money::formatCurrency($amount, $this->currency);
    }

    public function paymentLabel(): string
    {
        return config("payments.methods.{$this->payment_method}.label", $this->payment_method);
    }

    /** Link a guest can use to see their order. */
    public function publicUrl(): string
    {
        return URL::signedRoute('orders.show', $this);
    }

    public function getRouteKeyName(): string
    {
        return 'number';
    }

    /** Cancel the order and put its items back in stock (only once). */
    public function cancel(): void
    {
        DB::transaction(function () {
            $order = static::lockForUpdate()->find($this->id);

            if ($order->status === OrderStatus::Cancelled) {
                return;
            }

            foreach ($order->items as $item) {
                if ($item->product_id) {
                    Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                }
            }

            $order->update(['status' => OrderStatus::Cancelled]);
        });

        $this->refresh();
    }
}
