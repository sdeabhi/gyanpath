@props(['model' => null])

<x-admin.form.section
    :title="__('admin.form.seo_section')"
    :subtitle="__('admin.form.seo_subtitle')"
>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
        <x-admin.form.input
            name="meta_title_en"
            :label="__('admin.form.meta_title_en')"
            :value="$model?->meta_title_en"
        />
        <x-admin.form.input
            name="meta_title_hi"
            :label="__('admin.form.meta_title_hi')"
            :value="$model?->meta_title_hi"
        />
        <x-admin.form.textarea
            name="meta_description_en"
            :label="__('admin.form.meta_description_en')"
            :rows="2"
            :value="$model?->meta_description_en"
        />
        <x-admin.form.textarea
            name="meta_description_hi"
            :label="__('admin.form.meta_description_hi')"
            :rows="2"
            :value="$model?->meta_description_hi"
        />
    </div>
</x-admin.form.section>
