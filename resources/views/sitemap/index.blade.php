<?php 
echo '<?xml version="1.0" encoding="UTF-8"?>'; 
$freq = $settings->sitemap_frequency ?? 'weekly';
$prio = $settings->sitemap_priority ?? '0.8';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ url('/') }}</loc>
        <lastmod>{{ now()->toAtomString() }}</lastmod>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>

    @foreach ($products as $product)
        <url>
            <loc>{{ url('/product/' . $product->slug) }}</loc>
            <lastmod>{{ $product->updated_at->toAtomString() }}</lastmod>
            <changefreq>{{ $freq }}</changefreq>
            <priority>{{ $prio }}</priority>
        </url>
    @endforeach
</urlset>
