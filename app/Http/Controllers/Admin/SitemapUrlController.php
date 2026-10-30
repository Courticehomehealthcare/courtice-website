<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SitemapUrl;
use App\Models\Blog;
use App\Models\Service;
use App\Models\Product;
use App\Models\Category;
use App\Models\StaticPage;
use Illuminate\Http\Request;

class SitemapUrlController extends Controller
{
    public function index()
    {
        $urls = SitemapUrl::orderBy('priority', 'desc')->paginate(15);
        return view('admin.sitemap_urls.index', compact('urls'));
    }

    public function create()
    {
        return view('admin.sitemap_urls.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'url' => 'required|unique:sitemap_urls,url',
            'priority' => 'required|numeric|min:0|max:1',
            'changefreq' => 'required'
        ]);

        SitemapUrl::create($request->all() + ['source' => 'manual']);

        return redirect()->route('care.sitemap-urls.index')->with('success', 'URL added to sitemap.');
    }

    public function edit(SitemapUrl $sitemapUrl)
    {
        return view('admin.sitemap_urls.edit', compact('sitemapUrl'));
    }

    public function update(Request $request, SitemapUrl $sitemapUrl)
    {
        $request->validate([
            'url' => 'required|unique:sitemap_urls,url,' . $sitemapUrl->id,
            'priority' => 'required|numeric|min:0|max:1',
            'changefreq' => 'required'
        ]);

        $sitemapUrl->update($request->all());

        return redirect()->route('care.sitemap-urls.index')->with('success', 'URL updated.');
    }

    public function destroy(SitemapUrl $sitemapUrl)
    {
        $sitemapUrl->delete();
        return redirect()->route('care.sitemap-urls.index')->with('success', 'URL removed from sitemap.');
    }

    public function sync()
    {
        $added = 0;
        $switchedOff = 0;

        // Create or refresh one sitemap row. A page that exists is switched ON.
        $upsert = function (string $url, $priority, string $freq, string $source, $lastmod = null) use (&$added) {
            $row = SitemapUrl::firstOrNew(['url' => $url]);
            if (!$row->exists) {
                $added++;
                $row->lastmod = $lastmod ?: now();
            } elseif ($lastmod) {
                $row->lastmod = $lastmod;
            }
            $row->priority = $priority;
            $row->changefreq = $freq;
            $row->source = $source;
            $row->is_active = true;
            $row->save();
        };

        // Switch OFF rows of one source whose page no longer exists (nothing is deleted).
        $prune = function (string $source, array $validUrls) use (&$switchedOff) {
            $switchedOff += SitemapUrl::where('source', $source)
                ->where('is_active', true)
                ->whereNotIn('url', $validUrls)
                ->update(['is_active' => false]);
        };

        // 1. Static core pages ("/products" is left out until the shop launches - robots.txt blocks it)
        $statics = [
            '/' => [1.0, 'daily'],
            '/about' => [0.8, 'monthly'],
            '/services' => [0.9, 'weekly'],
            '/blog' => [0.8, 'weekly'],
            '/contact' => [0.7, 'monthly'],
        ];
        foreach ($statics as $url => $data) {
            $upsert($url, $data[0], $data[1], 'static');
        }

        // 2. Services - same rule as the public page route: active, category services or productrentals
        $validServices = [];
        foreach (Service::where('status', 1)->whereIn('pagecategory', ['services', 'productrentals'])->get() as $item) {
            if ($item->servicesUrl) {
                $url = service_url($item->servicesUrl, false);
                $validServices[] = $url;
                $upsert($url, 0.8, 'weekly', 'service', $item->updated_at);
            }
        }
        $prune('service', $validServices);

        // 3. Blogs
        $validBlogs = [];
        foreach (Blog::where('visible', 1)->get() as $item) {
            if ($item->blogurl) {
                $url = '/blog/' . $item->blogurl;
                $validBlogs[] = $url;
                $upsert($url, 0.7, 'weekly', 'blog', $item->updated_at);
            }
        }
        $prune('blog', $validBlogs);

        // 4. Static pages (policies etc.)
        $validStatic = [];
        foreach (StaticPage::where('is_active', true)->get() as $item) {
            $url = '/' . $item->slug;
            $validStatic[] = $url;
            $upsert($url, 0.5, 'yearly', 'static_page', $item->updated_at);
        }
        $prune('static_page', $validStatic);

        // 5. Shop categories and products: OFF until the online shop launches.
        //    When it launches: remove "Disallow: /products" from robots.txt and restore the two loops below.
        $prune('category', []);
        $prune('product', []);
        /*
        foreach (Category::where('status', 1)->get() as $item) {
            if ($item->slug) {
                $upsert('/products/' . $item->slug, 0.8, 'monthly', 'category', $item->updated_at);
            }
        }
        foreach (Product::where('status', 1)->get() as $item) {
            if ($item->slug) {
                $upsert('/product-details/' . $item->slug, 0.8, 'weekly', 'product', $item->updated_at);
            }
        }
        */

        return redirect()->route('care.sitemap-urls.index')
            ->with('success', "Sitemap synced. {$added} new page(s) added, {$switchedOff} dead page(s) switched off.");
    }
}
