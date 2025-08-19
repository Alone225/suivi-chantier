<div class="p-6">
    <h3 class="text-lg font-medium text-gray-900">Détails du Projet</h3>
    <div class="mt-4 border-t border-gray-200">
        <dl class="divide-y divide-gray-200">
            @foreach($record->getAttributes() as $key => $value)
                <div class="px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">{{ $key }}</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">{{ is_array($value) ? json_encode($value) : $value }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</div>
