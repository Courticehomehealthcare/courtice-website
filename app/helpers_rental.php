<?php

if (!function_exists('service_url')) {
    /**
     * URL for a service page. Rental pages live under /rental, everything else under /services.
     */
    function service_url($slug, $absolute = true)
    {
        static $rentals = null;
        if ($rentals === null) {
            try {
                $rentals = \App\Models\Service::where('status', 1)
                    ->where('pagecategory', 'productrentals')
                    ->pluck('servicesUrl')->filter()->all();
            } catch (\Throwable $e) {
                $rentals = [];
            }
        }
        $slug = (string) $slug;
        if (in_array($slug, ['product-rentals', 'productrentals'], true)) {
            $path = '/rental';
        } elseif (in_array($slug, $rentals, true)) {
            $path = '/rental/' . $slug;
        } else {
            $path = '/services/' . $slug;
        }
        return $absolute ? url($path) : $path;
    }
}

if (!function_exists('hc_excerpt')) {
    /**
     * Plain-text excerpt for cards / meta descriptions from page HTML:
     * starts after the first </h1>, strips tags, decodes entities (&bull; &amp; ...), collapses whitespace.
     */
    function hc_excerpt($html, $limit = 120)
    {
        $html = (string) $html;
        if (preg_match('/<\/h1>(.*)/si', $html, $m)) { $html = $m[1]; }
        $html = preg_replace('/>\s*</', '> <', $html);
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = trim(preg_replace('/\s+/u', ' ', $text));
        return \Illuminate\Support\Str::limit($text, $limit);
    }
}