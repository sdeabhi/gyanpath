<x-admin-layout :title="$isEdit ? __('admin.form.edit_title', ['item' => 'User']) : __('admin.form.create_title', ['item' => 'User'])">
    <x-admin.page-header :title="$isEdit ? __('admin.form.edit_title', ['item' => 'User']) : __('admin.form.create_title', ['item' => 'User'])">
        <x-slot:actions>
            <x-ui.button :href="route('admin.users.index')" variant="secondary" icon="arrow_back">
                {{ __('admin.actions.cancel') }}
            </x-ui.button>
        </x-slot:actions>
    </x-admin.page-header>

    <form method="POST" action="{{ $isEdit ? route('admin.users.update', $user) : route('admin.users.store') }}" class="flex flex-col gap-gutter-lg max-w-3xl">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <x-admin.form.errors />

        <x-admin.form.section :title="__('admin.form.basic_section')">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                <x-admin.form.input name="name" :label="__('admin.form.user_name')" :value="$user->name" required />
                <x-admin.form.input name="email" type="email" :label="__('admin.form.email')" :value="$user->email" required />
                <x-admin.form.input
                    name="password"
                    type="password"
                    :label="__('admin.form.password')"
                    :required="! $isEdit"
                    :help="$isEdit ? __('admin.form.password_help_edit') : null"
                />
                <x-admin.form.input
                    name="password_confirmation"
                    type="password"
                    :label="__('admin.form.password_confirmation')"
                    :required="! $isEdit"
                />
                <x-admin.form.select name="role" :label="__('admin.form.role')" :options="$roleOptions" :selected="$user->role" required />
                <x-admin.form.select name="preferred_locale" :label="__('admin.form.preferred_locale')" :options="$localeOptions" :selected="$user->preferred_locale" required />
            </div>

            <div class="pt-gutter-xs">
                <x-admin.form.checkbox name="is_active" :label="__('admin.form.is_active')" :checked="$user->is_active" :help="__('admin.form.is_active_help')" />
            </div>
        </x-admin.form.section>

        <x-admin.form.actions
            :submit-label="$isEdit ? __('admin.actions.update') : __('admin.actions.save')"
            :cancel-href="route('admin.users.index')"
        />
    </form>
</x-admin-layout>
