<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

    
    @foreach ($pages as $pageInfo)
        <url>
            <loc>{{ $pageInfo->page }}</loc>
            <lastmod>{{ $pageInfo->lastmod }}</lastmod>
            
            <changefreq>{{ $pageInfo->changefreq }}</changefreq>
            <priority>{{ $pageInfo->priority }}</priority>
        </url>
    @endforeach

</urlset>