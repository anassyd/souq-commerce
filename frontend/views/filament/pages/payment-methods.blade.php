<x-filament-panels::page>
    <x-filament::section>
        <p class="text-sm">
            طريقة الدفع بتظهر للعميل لما مفاتيحها تتكتب في ملف <code>.env</code> على السيرفر. بعد ما تكتب المفاتيح شغّل
            <code dir="ltr">php artisan config:cache</code>.
            وفي لوحة كل بوابة، حط رابط الـ Webhook بتاعها:
            <code dir="ltr">{{ $webhookBase }}/{اسم الطريقة}</code>
        </p>
    </x-filament::section>

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white dark:border-white/10 dark:bg-gray-900">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 dark:bg-white/5">
                <tr>
                    <th class="p-3 text-start font-medium">الطريقة</th>
                    @foreach (config('store.countries') as $country)
                        <th class="p-3 text-start font-medium">{{ $country['name'] }}</th>
                    @endforeach
                    <th class="p-3 text-start font-medium">المفاتيح المطلوبة في .env</th>
                    <th class="p-3 text-start font-medium">Webhook</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-white/10">
                @foreach ($methods as $key => $m)
                    <tr>
                        <td class="p-3">
                            <p class="font-semibold">{{ $m['gateway']->label() }}</p>
                            <p class="text-xs text-gray-500" dir="ltr">{{ $key }}</p>
                        </td>
                        @foreach (array_keys(config('store.countries')) as $c)
                            <td class="p-3">
                                @if (! in_array($c, $m['countries']))
                                    <span class="text-gray-400">—</span>
                                @elseif ($m['available'][$c])
                                    <x-filament::badge color="success">شغالة</x-filament::badge>
                                @else
                                    <x-filament::badge color="gray">محتاجة مفاتيح</x-filament::badge>
                                @endif
                            </td>
                        @endforeach
                        <td class="p-3 text-xs" dir="ltr">{{ implode(', ', \App\Filament\Pages\PaymentMethods::KEYS[$key] ?? []) }}</td>
                        <td class="p-3 text-xs" dir="ltr">{{ $m['gateway']->isOnline() ? '/payments/webhook/'.$key : '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-filament-panels::page>
