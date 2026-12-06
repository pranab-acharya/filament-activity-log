<table class="w-full table-fixed divide-y divide-gray-200 text-start text-sm dark:divide-white/5">
    <thead class="bg-gray-50 dark:bg-white/5">
        <tr>
            <th class="w-1/5 px-4 py-2 text-start text-sm font-semibold text-gray-950 dark:text-white">
                @lang('filament-activity-log::activities.table.field')
            </th>
            <th class="w-2/5 px-4 py-2 text-start text-sm font-semibold text-gray-950 dark:text-white">
                @lang('filament-activity-log::activities.table.old')
            </th>
            <th class="w-2/5 px-4 py-2 text-start text-sm font-semibold text-gray-950 dark:text-white">
                @lang('filament-activity-log::activities.table.new')
            </th>
        </tr>
    </thead>

    <tbody class="divide-y divide-gray-200 dark:divide-white/5">
        @foreach ($changes['attributes'] as $key => $newValue)
            @php
                $field = $logger->getFieldByName($key);
                if (!$field) {
                    continue;
                }

                $oldValue = $changes['old'][$key] ?? null;

                if($field->display($oldValue, raw: true) === $field->display($newValue, raw: true)) {
                    // Skip display if it's the same value.
                    continue;
                }
            @endphp

            <tr>
                <td class="px-4 py-2 align-top">
                    {{ $field->getLabel() }}
                </td>

                @if ($field->is('difference'))
                    <td
                        colspan="2"
                        class="px-4 py-2 align-top break-all whitespace-normal"
                    >
                        {{ view('filament-activity-log::components.difference', [
                            'options' => $field->options,
                            'oldValue' => $field->display($oldValue, raw: true),
                            'newValue' => $field->display($newValue, raw: true),
                        ]) }}
                    </td>
                @else
                    <td class="overflow-x-auto px-4 py-2 align-top">
                        {{ $field->display($oldValue) }}
                    </td>

                    <td class="overflow-x-auto px-4 py-2 align-top">
                        {{ $field->display($newValue) }}
                    </td>
                @endif
            </tr>
        @endforeach
    </tbody>
</table>
