<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use App\Payments\PaymentManager;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    public function getTitle(): string
    {
        return 'طلب رقم '.$this->record->number;
    }

    protected function getHeaderActions(): array
    {
        /** @var Order $order */
        $order = $this->record;
        $online = app(PaymentManager::class)->gateway($order->payment_method)->isOnline();

        return [
            Action::make('markPaid')
                ->label('تأكيد استلام الفلوس')
                ->icon('heroicon-o-banknotes')
                ->color('success')
                ->visible(fn () => $this->record->payment_status !== PaymentStatus::Paid && $this->record->status !== OrderStatus::Cancelled)
                ->requiresConfirmation()
                ->modalDescription('استخدمه للدفع عند الاستلام أو التحويل لما الفلوس توصلك فعلًا.')
                ->action(function () {
                    $this->record->update(['payment_status' => PaymentStatus::Paid, 'paid_at' => now()]);
                    $this->record->payments()->latest('id')->first()?->update(['status' => 'paid']);
                    $this->refreshFormData(['payment_status', 'paid_at']);
                    Notification::make()->title('اتسجل إن الطلب مدفوع')->success()->send();
                }),

            Action::make('verifyPayment')
                ->label('التحقق من بوابة الدفع')
                ->icon('heroicon-o-arrow-path')
                ->visible(fn () => $online && $this->record->payment_status !== PaymentStatus::Paid)
                ->action(function (PaymentManager $payments) {
                    $payment = $this->record->payments()->latest('id')->first();

                    if (! $payment?->reference) {
                        Notification::make()->title('مفيش عملية دفع مسجلة للطلب ده')->warning()->send();

                        return;
                    }

                    $status = $payments->gateway($payment->gateway)->verify($payment, new Request);
                    $payments->apply($payment, $status);
                    $this->record->refresh();
                    $this->refreshFormData(['status', 'payment_status', 'paid_at', 'payment_reference']);

                    Notification::make()->title('حالة الدفع: '.$this->record->payment_status->getLabel())->send();
                }),

            Action::make('cancel')
                ->label('إلغاء الطلب')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->visible(fn () => $this->record->status !== OrderStatus::Cancelled)
                ->requiresConfirmation()
                ->modalDescription('المنتجات هترجع للمخزون. لو العميل دفع أونلاين، رجّعله فلوسه من لوحة بوابة الدفع.')
                ->action(function () {
                    $this->record->cancel();
                    $this->refreshFormData(['status']);
                    Notification::make()->title('الطلب اتلغى والمخزون رجع')->success()->send();
                }),

            Action::make('view')
                ->label('صفحة العميل')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url(fn () => $this->record->publicUrl(), shouldOpenInNewTab: true),
        ];
    }

    /** Cancelling through the status field must also put the stock back. */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        /** @var Order $record */
        $cancelling = ($data['status'] ?? null) === OrderStatus::Cancelled->value || ($data['status'] ?? null) === OrderStatus::Cancelled;

        if ($cancelling && $record->status !== OrderStatus::Cancelled) {
            unset($data['status']);
            $record->update($data);
            $record->cancel();

            return $record;
        }

        if (($data['payment_status'] ?? null) === PaymentStatus::Paid->value && ! $record->paid_at) {
            $data['paid_at'] = now();
        }

        $record->update($data);

        return $record;
    }

    protected function getSaveFormAction(): Action
    {
        return parent::getSaveFormAction()->label('حفظ الحالة');
    }
}
