<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum OrderStatus: string implements HasColor, HasLabel
{
    case Pending = 'pending';
    case Processing = 'processing';
    case Shipped = 'shipped';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';

    public function getLabel(): string
    {
        // The store is in English, the admin panel in Arabic.
        if (app()->getLocale() !== 'ar') {
            return match ($this) {
                self::Pending => 'Awaiting confirmation',
                self::Processing => 'Being prepared',
                self::Shipped => 'Shipped',
                self::Delivered => 'Delivered',
                self::Cancelled => 'Cancelled',
            };
        }

        return match ($this) {
            self::Pending => 'بانتظار التأكيد',
            self::Processing => 'جاري التجهيز',
            self::Shipped => 'تم الشحن',
            self::Delivered => 'تم التوصيل',
            self::Cancelled => 'ملغي',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Processing => 'info',
            self::Shipped => 'primary',
            self::Delivered => 'success',
            self::Cancelled => 'danger',
        };
    }
}
