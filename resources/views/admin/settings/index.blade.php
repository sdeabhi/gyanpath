<x-admin-layout :title="__('admin.nav.settings')">
    <x-admin.page-header
        :title="__('admin.nav.settings')"
        :subtitle="__('admin.settings.subtitle')"
    >
        <x-slot:actions>
            <x-ui.button :href="route('admin.dashboard')" variant="secondary" icon="arrow_back">
                {{ __('admin.modules.back_to_dashboard') }}
            </x-ui.button>
        </x-slot:actions>
    </x-admin.page-header>

    @if (session('success'))
        <div class="mb-gutter-md">
            <x-ui.alert variant="success">{{ session('success') }}</x-ui.alert>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
        @csrf
        @method('PUT')

        <x-admin.form.errors />

        <x-admin.form.section :title="__('admin.settings.branding_section')">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                <x-admin.form.input name="settings[site_tagline][value_en]" :label="__('admin.settings.site_tagline_en')" :value="$values['site_tagline']['value_en']" />
                <x-admin.form.input name="settings[site_tagline][value_hi]" :label="__('admin.settings.site_tagline_hi')" :value="$values['site_tagline']['value_hi']" />
                <x-admin.form.input name="settings[hero_headline][value_en]" :label="__('admin.settings.hero_headline_en')" :value="$values['hero_headline']['value_en']" />
                <x-admin.form.input name="settings[hero_headline][value_hi]" :label="__('admin.settings.hero_headline_hi')" :value="$values['hero_headline']['value_hi']" />
                <x-admin.form.input name="settings[hero_badge][value_en]" :label="__('admin.settings.hero_badge_en')" :value="$values['hero_badge']['value_en']" />
                <x-admin.form.input name="settings[hero_badge][value_hi]" :label="__('admin.settings.hero_badge_hi')" :value="$values['hero_badge']['value_hi']" />
                <x-admin.form.textarea name="settings[footer_about][value_en]" :label="__('admin.settings.footer_about_en')" :value="$values['footer_about']['value_en']" :rows="3" />
                <x-admin.form.textarea name="settings[footer_about][value_hi]" :label="__('admin.settings.footer_about_hi')" :value="$values['footer_about']['value_hi']" :rows="3" />
                <x-admin.form.input type="email" name="settings[contact_email][value_en]" :label="__('admin.settings.contact_email')" :value="$values['contact_email']['value_en']" />
            </div>
        </x-admin.form.section>

        <x-admin.form.section :title="__('admin.settings.homepage_section')">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
                <x-admin.form.input type="number" name="settings[home_featured_subjects_count][value_en]" :label="__('admin.settings.featured_subjects_count')" :value="$values['home_featured_subjects_count']['value_en']" />
                <x-admin.form.input type="number" name="settings[home_recent_lessons_count][value_en]" :label="__('admin.settings.recent_lessons_count')" :value="$values['home_recent_lessons_count']['value_en']" />
                <x-admin.form.select
                    name="settings[ads_enabled][value_en]"
                    :label="__('admin.settings.ads_enabled')"
                    :options="['1' => __('admin.modules.yes'), '0' => __('admin.modules.no')]"
                    :value="$values['ads_enabled']['value_en'] !== '' ? $values['ads_enabled']['value_en'] : '1'"
                />
            </div>
        </x-admin.form.section>

        <x-admin.form.section :title="__('admin.settings.seo_section')">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                <x-admin.form.textarea name="settings[default_meta_description][value_en]" :label="__('admin.settings.meta_description_en')" :value="$values['default_meta_description']['value_en']" :rows="3" />
                <x-admin.form.textarea name="settings[default_meta_description][value_hi]" :label="__('admin.settings.meta_description_hi')" :value="$values['default_meta_description']['value_hi']" :rows="3" />
            </div>
        </x-admin.form.section>

        <x-admin.form.section :title="__('admin.settings.announcement_section')">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                <x-admin.form.select
                    name="settings[announcement_enabled][value_en]"
                    :label="__('admin.settings.announcement_enabled')"
                    :options="['0' => __('admin.modules.no'), '1' => __('admin.modules.yes')]"
                    :value="$values['announcement_enabled']['value_en'] !== '' ? $values['announcement_enabled']['value_en'] : '0'"
                />
                <x-admin.form.input type="url" name="settings[announcement_url][value_en]" :label="__('admin.settings.announcement_url')" :value="$values['announcement_url']['value_en']" />
                <x-admin.form.input name="settings[announcement_text][value_en]" :label="__('admin.settings.announcement_text_en')" :value="$values['announcement_text']['value_en']" />
                <x-admin.form.input name="settings[announcement_text][value_hi]" :label="__('admin.settings.announcement_text_hi')" :value="$values['announcement_text']['value_hi']" />
            </div>
        </x-admin.form.section>

        <x-admin.form.actions :cancel-url="route('admin.dashboard')" :is-edit="true" />
    </form>

    <section class="mt-gutter-xl rounded-sm border border-outline-variant bg-surface p-gutter-lg">
        <h2 class="text-base font-semibold text-on-surface mb-gutter-sm">{{ __('admin.settings.runtime_title') }}</h2>
        <dl class="divide-y divide-outline-variant text-sm">
            @foreach ($runtime as $row)
                <div class="py-gutter-xs flex items-center justify-between gap-gutter-md">
                    <dt class="text-on-surface-variant">{{ $row['label'] }}</dt>
                    <dd class="font-mono text-xs font-medium text-on-surface">{{ $row['value'] }}</dd>
                </div>
            @endforeach
        </dl>
    </section>
</x-admin-layout>
