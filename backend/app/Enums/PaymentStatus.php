<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum PaymentStatus: string implements HasColor, HasLabel
{
    case Unpaid = 'unpaid';     // cash on delivery, not collected yet
    case Pending = 'pending';   // waiting for the gateway or a bank transfer
    case Paid = 'paid';
    case Failed = 'failed';
    case Refunded = 'refunded';

    public function getLabel(): string
    {
        // The store is in English, the admin panel in Arabic.
        if (app()->getLocale() !== 'ar') {
            return match ($this) {
                self::Unpaid => 'Unpaid',
                self::Pending => 'Awaiting payment',
                self::Paid => 'Paid',
                self::Failed => 'Payment failed',
                self::Refunded => 'Refunded',
            };
        }

        return match ($this) {
            self::Unpaid => 'لم يُدفع',
            self::Pending => 'بانتظار الدفع',
            self::Paid => 'مدفوع',
            self::Failed => 'فشل الدفع',
            self::Refunded => 'مسترد',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Unpaid => 'gray',
            self::Pending => 'warning',
            self::Paid => 'success',
            self::Failed => 'danger',
            self::Refunded => 'info',
        };
    }
}
