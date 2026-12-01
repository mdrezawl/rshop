<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
    <!-- Homepage -->
    <url>
        <loc>{{ url('/') }}</loc>
        <lastmod>{{ now()->toAtomString() }}</lastmod>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>

    <!-- Main Catalog Page -->
    <url>
        <loc>{{ route('products.index') }}</loc>
        <lastmod>{{ now()->toAtomString() }}</lastmod>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
    </url>

    <!-- Live Order Tracking -->
    <url>
        <loc>{{ url('/track-order') }}</loc>
        <lastmod>{{ now()->toAtomString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>

    <!-- Active Products -->
    @foreach ($products as $product)
        @php
            $prodImg = $product->main_image ?: $product->image;
            $imgUrl = $prodImg ? (str_starts_with($prodImg, 'http') ? $prodImg : asset('storage/' . $prodImg)) : null;
        @endphp
        <url>
            <loc>{{ route('product.show', $product->slug ?? $product->id) }}</loc>
            <lastmod>{{ $product->updated_at ? $product->updated_at->toAtomString() : now()->toAtomString() }}</lastmod>
            <changefreq>{{ $settings->sitemap_products_frequency ?? 'daily' }}</changefreq>
            <priority>{{ $settings->sitemap_products_priority ?? '0.9' }}</priority>
            @if($imgUrl)
                <image:image>
                    <image:loc>{{ $imgUrl }}</image:loc>
                    <image:title>{{ $product->name }}</image:title>
                </image:image>
            @endif
        </url>
    @endforeach

    <!-- Categories -->
    @foreach ($categories as $category)
        <url>
            <loc>{{ url('/products?category=' . $category->slug) }}</loc>
            <lastmod>{{ $category->updated_at ? $category->updated_at->toAtomString() : now()->toAtomString() }}</lastmod>
            <changefreq>{{ $settings->sitemap_categories_frequency ?? 'weekly' }}</changefreq>
            <priority>{{ $settings->sitemap_categories_priority ?? '0.8' }}</priority>
        </url>
    @endforeach

    <!-- Approved Vendor Shops -->
    @foreach ($vendors as $vendor)
        <url>
            <loc>{{ route('vendor.shop', $vendor->id) }}</loc>
            <lastmod>{{ $vendor->updated_at ? $vendor->updated_at->toAtomString() : now()->toAtomString() }}</lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.8</priority>
        </url>
    @endforeach

    <!-- Dynamic CMS Pages -->
    @foreach ($pages as $page)
        <url>
            <loc>{{ url('/' . $page->slug) }}</loc>
            <lastmod>{{ $page->updated_at ? $page->updated_at->toAtomString() : now()->toAtomString() }}</lastmod>
            <changefreq>{{ $settings->sitemap_pages_frequency ?? 'monthly' }}</changefreq>
            <priority>{{ $settings->sitemap_pages_priority ?? '0.7' }}</priority>
        </url>
    @endforeach
</urlset>
