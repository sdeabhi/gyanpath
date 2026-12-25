@if ($errors->any())
    <x-ui.alert variant="error" class="mb-gutter-md">
        <p class="font-semibold mb-gutter-xs">{{ __('admin.form.validation_summary') }}</p>
        <ul class="list-disc pl-gutter-lg space-y-0.5 text-xs">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </x-ui.alert>
@endif
