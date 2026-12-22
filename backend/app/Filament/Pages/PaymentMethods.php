<?php

namespace App\Filament\Pages;

use App\Payments\PaymentManager;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

/** Read-only overview: which payment methods are live, and which .env keys each one needs. */
class PaymentMethods extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static ?string $navigationLabel = 'طرق الدفع';

    protected static ?string $title = 'طرق الدفع';

    protected static ?int $navigationSort = 6;

    protected string $view = 'filament.pages.payment-methods';

    /** .env keys per method, shown to the admin so they know what to fill in. */
    public const KEYS = [
        'cod' => ['PAY_COD_ENABLED'],
        'bank_transfer' => ['PAY_BANK_NAME', 'PAY_BANK_IBAN'],
        'moyasar' => ['MOYASAR_SECRET_KEY'],
        'tabby' => ['TABBY_SECRET_KEY', 'TABBY_MERCHANT_CODE'],
        'tamara' => ['TAMARA_API_TOKEN', 'TAMARA_BASE_URL'],
        'tap' => ['TAP_SA_SECRET_KEY'],
        'paytabs' => ['PAYTABS_SA_PROFILE_ID', 'PAYTABS_SA_SERVER_KEY'],
    ];

    protected function getViewData(): array
    {
        return [
            'methods' => app(PaymentManager::class)->overview(),
            'webhookBase' => url('/payments/webhook'),
        ];
    }
}
