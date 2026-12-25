{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ route('home') }}</loc>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc>{{ route('categories.index') }}</loc>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('subjects.index') }}</loc>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc>{{ route('quizzes.index') }}</loc>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    @foreach (['pages.about', 'pages.contact', 'pages.privacy', 'pages.terms', 'pages.disclaimer', 'pages.editorial'] as $staticRoute)
        <url>
            <loc>{{ route($staticRoute) }}</loc>
            <changefreq>monthly</changefreq>
            <priority>0.4</priority>
        </url>
    @endforeach
    @foreach ($categories as $category)
        <url>
            <loc>{{ route('categories.show', $category->slug) }}</loc>
            <lastmod>{{ $category->updated_at->toAtomString() }}</lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.8</priority>
        </url>
    @endforeach
    @foreach ($subjects as $subject)
        <url>
            <loc>{{ route('subjects.show', $subject->slug) }}</loc>
            <lastmod>{{ $subject->updated_at->toAtomString() }}</lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.8</priority>
        </url>
    @endforeach
    @foreach ($chapters as $chapter)
        <url>
            <loc>{{ route('chapters.show', [$chapter->subject->slug, $chapter->slug]) }}</loc>
            <lastmod>{{ $chapter->updated_at->toAtomString() }}</lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.7</priority>
        </url>
    @endforeach
    @foreach ($lessons as $lesson)
        <url>
            <loc>{{ route('lessons.show', $lesson->slug) }}</loc>
            <lastmod>{{ $lesson->updated_at->toAtomString() }}</lastmod>
            <changefreq>monthly</changefreq>
            <priority>0.7</priority>
        </url>
    @endforeach
    @foreach ($quizzes as $quiz)
        <url>
            <loc>{{ route('quizzes.show', $quiz->slug) }}</loc>
            <lastmod>{{ $quiz->updated_at->toAtomString() }}</lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.7</priority>
        </url>
    @endforeach
</urlset>
