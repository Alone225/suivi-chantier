<div class="p-6">
    <dl class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div class="relative overflow-hidden rounded-lg bg-white px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6">
            <dt>
                <p class="truncate text-sm font-medium text-gray-500">Revenus Totaux (Encaissés)</p>
            </dt>
            <dd class="flex items-baseline pb-6 sm:pb-7">
                <p class="text-2xl font-semibold text-gray-900">{{ number_format($income, 0, '.', ' ') }} FCFA</p>
            </dd>
        </div>
        <div class="relative overflow-hidden rounded-lg bg-white px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6">
            <dt>
                <p class="truncate text-sm font-medium text-gray-500">Dépenses Totales (Approuvées)</p>
            </dt>
            <dd class="flex items-baseline pb-6 sm:pb-7">
                <p class="text-2xl font-semibold text-gray-900">{{ number_format($expenses, 0, '.', ' ') }} FCFA</p>
            </dd>
        </div>
        <div class="relative overflow-hidden rounded-lg bg-white px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6">
            <dt>
                <p class="truncate text-sm font-medium text-gray-500">Bénéfice / Perte</p>
            </dt>
            <dd class="flex items-baseline pb-6 sm:pb-7">
                <p @class([
                    'text-2xl font-semibold',
                    'text-green-600' => $profit >= 0,
                    'text-red-600' => $profit < 0,
                ])>
                    {{ number_format($profit, 0, '.', ' ') }} FCFA
                </p>
            </dd>
        </div>
        <div class="relative overflow-hidden rounded-lg bg-white px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6">
            <dt>
                <p class="truncate text-sm font-medium text-gray-500">Marge Bénéficiaire</p>
            </dt>
            <dd class="flex items-baseline pb-6 sm:pb-7">
                <p @class([
                    'text-2xl font-semibold',
                    'text-green-600' => $profit >= 0,
                    'text-red-600' => $profit < 0,
                ])>
                    {{ $margin }} %
                </p>
            </dd>
        </div>
    </dl>
</div>
