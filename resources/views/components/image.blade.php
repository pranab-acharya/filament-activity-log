<div class="flex flex-wrap gap-2">
    @foreach ((array) $value as $_value)
        <x-filament::avatar
            :src="$_value"
            size="lg"
            :circular="$field->rounded === 'circle'"
        />
    @endforeach
</div>
