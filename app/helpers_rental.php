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
