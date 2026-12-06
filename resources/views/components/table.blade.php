@if (!empty($value))
    @php
        $tableFields = $field->table->getFields();
        $isHtmlAllowed = $field->isHtmlAllowed();
    @endphp

    <div class="w-full overflow-x-auto rounded-lg border border-gray-200 dark:border-white/5">
        <table class="w-full table-auto divide-y divide-gray-200 text-start text-sm dark:divide-white/5">
            <thead class="bg-gray-50 dark:bg-white/5">
                <tr>
                    @foreach ($tableFields as $tableField)
                        <th class="p-2 text-start text-sm font-semibold text-gray-950 dark:text-white">
                            {{ $tableField->getLabel() }}
                        </th>
                    @endforeach
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 dark:divide-white/5">
                @foreach ($value as $item)
                    <tr>
                        @foreach ($tableFields as $tableField)
                            <td class="p-2 align-top">
                                @php
                                    $rawValue = $item[$tableField->name] ?? data_get($item, $tableField->name);
                                    $dispayValue = $tableField->display($rawValue);
                                @endphp

                                @if ($isHtmlAllowed)
                                    {!! $dispayValue !!}
                                @else
                                    {{ $dispayValue }}
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
