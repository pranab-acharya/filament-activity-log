<table class="w-full table-fixed divide-y divide-gray-200 text-start text-sm dark:divide-white/5">
    <thead class="bg-gray-50 dark:bg-white/5">
        <tr>
            <th class="w-1/5 px-4 py-2 text-start text-sm font-semibold text-gray-950 dark:text-white">
                @lang('filament-activity-log::activities.table.field')
            </th>
            <th class="w-4/5 px-4 py-2 text-start text-sm font-semibold text-gray-950 dark:text-white">
                @lang('filament-activity-log::activities.table.value')
            </th>
        </tr>
    </thead>

    <tbody class="divide-y divide-gray-200 dark:divide-white/5">
        @foreach ($changes['attributes'] as $key => $value)
            @php
                $field = $logger->getFieldByName($key);
                if (!$field) {
                    continue;
                }
            @endphp

            <tr>
                <td class="px-4 py-2 align-top">
                    {{ $field->getLabel() }}
                </td>

                <td class="overflow-x-auto px-4 py-2 align-top">
                    {{ $field->display($value) }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
