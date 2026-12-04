<?php

namespace App\Http\Controllers;

use App\Models\ContactUs;
use App\Models\Service;
use App\Models\Category;
use App\Models\Product;
use App\Models\StaticPage;
use App\Models\SeoPage;
use Illuminate\Support\Str;
use App\Mail\ContactFormSubmitted;
use App\Mail\ContactThankYou;
use Illuminate\Http\Request;

use App\Services\ShopifyStorefrontService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class PagesController extends Controller
{
    public function __construct(private ShopifyStorefrontService $shopify) {}

    public function about()
    {
        $seo = SeoPage::forPage('about');
        return view('pages/about', compact('seo'));
    }

    public function coming_soon()
    {
        return view('pages/coming-soon');
    }











    public function faq()
    {
        return view('pages/faq');
    }

    public function services()
    {
        $seo = SeoPage::forPage('services');
        $banners = \App\Models\Carousel::where('page', 'services')->latest()->get();
        $allServices = Service::where('status', 1)
            ->whereIn('pagecategory', ['services', 'Services'])
            ->orderBy('ServicesTitle')
            ->get();

        $rentals = $allServices->firstWhere('servicesUrl', 'product-rentals');
        $shipping = $allServices->firstWhere('servicesUrl', 'online-in-store-shipping-options');
        $fittings = $allServices->firstWhere('servicesUrl', 'professional-fittings-for-braces-supports');

        $services = $allServices;

        $servicesFaqs = \App\Models\Faq::where('page', 'services')
            ->orWhereJsonContains('page', 'services')
            ->orderByDesc('created_at')
            ->get();

        return view('pages/services', compact('seo', 'services', 'banners', 'servicesFaqs', 'rentals', 'shipping', 'fittings'));
    }


    public function service_details($slug)
    {
        $service = Service::where('status', 1)
            ->whereIn('pagecategory', ['services', 'productrentals'])
            ->where('servicesUrl', $slug)
            ->first();

        if (!$service) {
            $service = Service::where('status', 1)
                ->whereIn('pagecategory', ['services', 'productrentals'])
                ->get()
                ->first(function ($item) use ($slug) {
                    return Str::slug($item->ServicesTitle) === $slug;
                });
        }

        abort_unless($service, 404);
        // Rentals live under /rental ; keep one URL per page (301 from the other prefix). Loop-free: prefix checks only.
        $isRentalHub = in_array($service->servicesUrl, ['product-rentals', 'productrentals'], true);
        $isRental = $isRentalHub || $service->pagecategory === 'productrentals';
        $onRental = request()->is('rental', 'rental/*');
        if ($isRentalHub) {
            if (!request()->is('rental')) { return redirect('/rental', 301); }
        } elseif ($isRental) {
            if (!request()->is('rental/*')) { return redirect('/rental/' . $service->servicesUrl, 301); }
        } elseif ($onRental) {
            return redirect('/services/' . $service->servicesUrl, 301);
        }

        $allServices = Service::where('status', 1)->whereIn('pagecategory', ['services', 'productrentals'])->get();
        $services = $allServices->where('Serviceid', '!=', $service->Serviceid);

        $rentals = $allServices->firstWhere('servicesUrl', 'product-rentals');
        $shipping = $allServices->firstWhere('servicesUrl', 'online-in-store-shipping-options');
        $fittings = $allServices->firstWhere('servicesUrl', 'professional-fittings-for-braces-supports');

        if (in_array($service->servicesUrl, ['product-rentals', 'productrentals'])) {
            $subServices = $allServices->where('pagecategory', 'productrentals');
        } else {
            $subServices = $allServices->where('pagesubcategory', $service->pagecategory);
        }

        $seo = (object) [
            'meta_title'       => $service->seo_title ?: ($service->ServicesTitle . ' | Courtice Home Health Care'),
            'meta_description' => $service->seo_description ?: Str::limit(strip_tags($service->ServicesText ?? ''), 160),
            'meta_keywords'    => $service->seo_keywords,
            'og_title'         => $service->og_title ?: $service->ServicesTitle,
            'og_description'   => $service->og_description ?: Str::limit(strip_tags($service->ServicesText ?? ''), 160),
            'og_image'         => $service->og_image ?: $service->serviceimage,
            'canonical_url'    => $service->canonical_url ?: url()->current(),
        ];

        return view('pages/service-details', compact('service', 'services', 'rentals', 'shipping', 'fittings', 'subServices', 'allServices', 'seo'));
    }

    public function collections(Request $request)
    {
        $per_page = (int)$request->get('per_page', 12);
        $sort_by = $request->get('sort_by', 'TITLE');
        $reverse = false;
        $sortKey = 'TITLE';

        if ($sort_by == 'price-low-high') { $sortKey = 'PRICE'; $reverse = false; }
        elseif ($sort_by == 'price-high-low') { $sortKey = 'PRICE'; $reverse = true; }
        elseif ($sort_by == 'newest') { $sortKey = 'CREATED_AT'; $reverse = true; }
        elseif ($sort_by == 'title-desc') { $sortKey = 'TITLE'; $reverse = true; }

        $filters = [];
        if ($request->filled('min_price') || $request->filled('max_price')) {
            $priceFilter = ['price' => []];
            if ($request->filled('min_price')) $priceFilter['price']['min'] = (float)$request->min_price;
            if ($request->filled('max_price')) $priceFilter['price']['max'] = (float)$request->max_price;
            $filters[] = $priceFilter;
        }
        if ($request->get('in_stock') == 'true') {
            $filters[] = ['available' => true];
        }

        $tag = $this->visibleTag();

        $data = $this->shopify->query('
            query($first: Int, $last: Int, $after: String, $before: String, $sortKey: ProductSortKeys, $reverse: Boolean, $query: String, $tagFilters: [ProductFilter!]) {
                products(first: $first, last: $last, after: $after, before: $before, sortKey: $sortKey, reverse: $reverse, query: $query) {
                    pageInfo { hasNextPage hasPreviousPage startCursor endCursor }
                    edges {
                        cursor
                        node {
                            id title handle description
                            priceRange { minVariantPrice { amount currencyCode } }
                            compareAtPriceRange { minVariantPrice { amount } }
                            images(first: 1) { edges { node { url altText } } }
                            availableForSale
                        }
                    }
                }
                collections(first: 20) {
                    edges {
                        node { title handle image { url } products(first: 1, filters: $tagFilters) { edges { node { id } } } }
                    }
                }
            }',
            [
                'first' => $request->cursor_before ? null : $per_page,
                'last' => $request->cursor_before ? $per_page : null,
                'after' => $request->cursor_after,
                'before' => $request->cursor_before,
                'sortKey' => $sortKey,
                'reverse' => $reverse,
                'query' => $this->shopSearchQuery($request, $tag),
                'tagFilters' => $tag ? [['tag' => $tag]] : null
            ]
        );

        if (isset($data['errors'])) {
            Log::error('Shopify Errors', ['errors' => $data['errors']]);
            $data['data'] = null;
        }

        if (!isset($data['data'])) {
            $is_root = true;
            $category = (object)[
                'categoriename' => 'Shop by Category',
                'slug' => 'all-products',
                'meta_title' => 'Shop Home Health Care Supplies',
                'meta_description' => 'Browse mobility aids, bath safety equipment, compression garments and medical supplies from Courtice Home Health Care in Courtice, Ontario. Call (905) 721-0004.',
                'meta_keywords' => ''
            ];
            $products = collect();
            $categories = collect();
            $pageInfo = ['hasNextPage' => false, 'hasPreviousPage' => false, 'startCursor' => null, 'endCursor' => null];
            return $this->shopView(compact('category', 'products', 'categories', 'is_root', 'pageInfo'));
        }

        $menuLabel = $this->menuTagLabel($request);
        $is_root = !$menuLabel;
        $pageInfo = $data['data']['products']['pageInfo'];
        $category = (object)[
            'categoriename' => $menuLabel ?: 'Shop by Category',
            'slug' => 'all-products',
            'meta_title' => 'Shop Home Health Care Supplies',
            'meta_description' => 'Browse mobility aids, bath safety equipment, compression garments and medical supplies from Courtice Home Health Care in Courtice, Ontario. Call (905) 721-0004.',
            'meta_keywords' => 'home health care, medical supplies, mobility aids'
        ];

        $products = collect($data['data']['products']['edges'])->map(function($e) {
            $currentPrice = $e['node']['priceRange']['minVariantPrice']['amount'];
            $comparePrice = $e['node']['compareAtPriceRange']['minVariantPrice']['amount'] ?? null;

            return (object)[
                'id' => $e['node']['id'],
                'name' => $e['node']['title'],
                'slug' => $e['node']['handle'],
                'description' => $e['node']['description'] ?? '',
                'price' => ((float) $comparePrice > (float) $currentPrice) ? $comparePrice : $currentPrice,
                'sale_price' => ((float) $comparePrice > (float) $currentPrice) ? $currentPrice : null,
                'main_image' => $e['node']['images']['edges'][0]['node']['url'] ?? null,
                'is_available' => $e['node']['availableForSale'] ?? false
            ];
        });

        $categories = collect($data['data']['collections']['edges'])
            ->filter(fn($e) => !$tag || !empty($e['node']['products']['edges']))
            ->map(fn($e) => (object)[
            'categoriename' => $e['node']['title'],
            'slug' => $e['node']['handle'],
            'image' => $e['node']['image']['url'] ?? asset('assets/images/resources/no-image.jpg')
        ]);

        return $this->shopView(compact('category', 'products', 'categories', 'is_root', 'pageInfo'));
    }

    public function products(Request $request, $slug)
    {
        $legacy = config('shop_menu.legacy_redirects', []);
        if (array_key_exists($slug, $legacy)) {
            $to = $legacy[$slug];
            return redirect()->to($to ? route('collections', ['tag' => implode(',', $to)]) : route('collections'), 301);
        }

        $per_page = (int)$request->get('per_page', 12);
        $sort_by = $request->get('sort_by', 'TITLE');
        $reverse = false;
        $sortKey = 'TITLE';

        if ($sort_by == 'price-low-high') { $sortKey = 'PRICE'; $reverse = false; }
        elseif ($sort_by == 'price-high-low') { $sortKey = 'PRICE'; $reverse = true; }
        elseif ($sort_by == 'newest') { $sortKey = 'CREATED'; $reverse = true; }
        elseif ($sort_by == 'title-desc') { $sortKey = 'TITLE'; $reverse = true; }

        $filters = [];
        if ($request->filled('min_price') || $request->filled('max_price')) {
            $priceFilter = ['price' => []];
            if ($request->filled('min_price')) $priceFilter['price']['min'] = (float)$request->min_price;
            if ($request->filled('max_price')) $priceFilter['price']['max'] = (float)$request->max_price;
            $filters[] = $priceFilter;
        }
        if ($request->get('in_stock') == 'true') {
            $filters[] = ['available' => true];
        }
        if (config('shop.hide_out_of_stock') && !collect($filters)->contains(fn($f) => isset($f['available']))) {
            $filters[] = ['available' => true];
        }
        $tag = $this->visibleTag();
        if ($tag) {
            $filters[] = ['tag' => $tag];
        }

        $data = $this->shopify->query('
            query($handle: String!, $first: Int, $last: Int, $after: String, $before: String, $sortKey: ProductCollectionSortKeys, $reverse: Boolean, $filters: [ProductFilter!], $tagFilters: [ProductFilter!]) {
                collectionByHandle(handle: $handle) {
                    title
                    description
                    descriptionHtml
                    seo { title description }
                    products(first: $first, last: $last, after: $after, before: $before, sortKey: $sortKey, reverse: $reverse, filters: $filters) {
                        pageInfo { hasNextPage hasPreviousPage startCursor endCursor }
                        edges {
                            cursor
                            node {
                                id title handle description
                                priceRange { minVariantPrice { amount currencyCode } }
                                compareAtPriceRange { minVariantPrice { amount } }
                                images(first: 1) { edges { node { url altText } } }
                                availableForSale
                            }
                        }
                    }
                }
                collections(first: 20) {
                    edges {
                        node { title handle products(first: 1, filters: $tagFilters) { edges { node { id } } } }
                    }
                }
            }',
            [
                'handle' => $slug,
                'first' => $request->cursor_before ? null : $per_page,
                'last' => $request->cursor_before ? $per_page : null,
                'after' => $request->cursor_after,
                'before' => $request->cursor_before,
                'sortKey' => $sortKey,
                'reverse' => $reverse,
                'filters' => $filters ?: null,
                'tagFilters' => $tag ? [['tag' => $tag]] : null
            ]
        );

        if (isset($data['errors'])) {
            Log::error('Shopify Errors Collection', ['errors' => $data['errors']]);
            $data['data'] = null;
        }

        if (isset($data['data']) && array_key_exists('collectionByHandle', $data['data']) && $data['data']['collectionByHandle'] === null) {
            abort(404);
        }

        if (!isset($data['data']) || !isset($data['data']['collectionByHandle'])) {
            $category = (object)[
                'categoriename' => 'Products',
                'slug' => $slug,
                'meta_title' => 'Products',
                'meta_description' => '',
                'meta_keywords' => ''
            ];
            $products = collect();
            $categories = collect();
            $pageInfo = ['hasNextPage' => false, 'hasPreviousPage' => false, 'startCursor' => null, 'endCursor' => null];
            $is_root = false;
            return $this->shopView(compact('category', 'products', 'categories', 'is_root', 'pageInfo'));
        }

        $collectionData = $data['data']['collectionByHandle'];
        $pageInfo = $collectionData['products']['pageInfo'];

        $category = (object)[
            'categoriename' => $collectionData['title'],
            'slug' => $slug,
            'description_html' => $collectionData['descriptionHtml'] ?? '',
            'meta_title' => trim($collectionData['seo']['title'] ?? '') ?: $collectionData['title'],
            'meta_description' => trim($collectionData['seo']['description'] ?? '') ?: Str::limit(trim(strip_tags($collectionData['description'] ?? '')), 160),
            'meta_keywords' => ''
        ];

        $products = collect($collectionData['products']['edges'])->map(function($e) {
            $currentPrice = $e['node']['priceRange']['minVariantPrice']['amount'];
            $comparePrice = $e['node']['compareAtPriceRange']['minVariantPrice']['amount'] ?? null;

            return (object)[
                'id' => $e['node']['id'],
                'name' => $e['node']['title'],
                'slug' => $e['node']['handle'],
                'description' => $e['node']['description'] ?? '',
                'price' => ((float) $comparePrice > (float) $currentPrice) ? $comparePrice : $currentPrice,
                'sale_price' => ((float) $comparePrice > (float) $currentPrice) ? $currentPrice : null,
                'main_image' => $e['node']['images']['edges'][0]['node']['url'] ?? null,
                'is_available' => $e['node']['availableForSale'] ?? false
            ];
        });

        $categories = collect($data['data']['collections']['edges'])
            ->filter(fn($e) => !$tag || !empty($e['node']['products']['edges']))
            ->map(fn($e) => (object)[
            'categoriename' => $e['node']['title'],
            'slug' => $e['node']['handle'],
            'image' => $e['node']['image']['url'] ?? asset('assets/images/resources/no-image.jpg')
        ]);

        $is_root = false;
        return $this->shopView(compact('category', 'products', 'categories', 'is_root', 'pageInfo'));
    }

    public function product_details($slug)
    {
        $data = $this->shopify->query('
            query($handle: String!) {
                productByHandle(handle: $handle) {
                    id title description descriptionHtml handle productType vendor
                    seo { title description }
                    images(first: 10) { edges { node { url altText } } }
                    options { name values }
                    variants(first: 100) {
                        edges {
                            node {
                                id title availableForSale sku
                                price { amount currencyCode }
                                compareAtPrice { amount }
                                selectedOptions { name value }
                            }
                        }
                    }
                    collections(first: 1) { edges { node { title handle } } }
                }
            }',
            ['handle' => $slug]
        );

        if (!isset($data['data'])) {
            Log::error('Shopify product lookup failed', ['handle' => $slug, 'errors' => $data['errors'] ?? null]);
            abort(503);
        }
        if (!isset($data['data']['productByHandle'])) {
            abort(404);
        }

        $productData = $data['data']['productByHandle'];

        $mainVariant = $productData['variants']['edges'][0]['node'] ?? null;
        $currentPrice = $mainVariant['price']['amount'] ?? null;
        $comparePrice = $mainVariant['compareAtPrice']['amount'] ?? null;

        $product = (object)[
            'id' => $productData['id'],
            'name' => $productData['title'],
            'slug' => $productData['handle'],
            'description' => $productData['description'],
            'description_html' => $productData['descriptionHtml'] ?? nl2br(e($productData['description'])),
            'small_description' => Str::limit(
                (preg_match('/<p[^>]*>(.*?)<\/p>/is', $productData['descriptionHtml'] ?? '', $mm) && trim(strip_tags($mm[1])) !== '')
                    ? trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($mm[1]))))
                    : trim(strip_tags($productData['description'])),
                260
            ),
            'main_image' => $productData['images']['edges'][0]['node']['url'] ?? null,
            'main_image_alt' => trim($productData['images']['edges'][0]['node']['altText'] ?? ''),
            'price' => ((float) $comparePrice > (float) $currentPrice) ? $comparePrice : $currentPrice,
            'sale_price' => ((float) $comparePrice > (float) $currentPrice) ? $currentPrice : null,
            'images' => collect($productData['images']['edges'])->skip(1)->map(fn($e) => (object)['image' => $e['node']['url'], 'alt' => trim($e['node']['altText'] ?? '')]),
            'category' => (object)[
                'categoriename' => $productData['collections']['edges'][0]['node']['title'] ?? 'Shop',
                'slug' => $productData['collections']['edges'][0]['node']['handle'] ?? 'shop'
            ],
            'meta_title' => trim($productData['seo']['title'] ?? '') ?: $productData['title'],
            'meta_description' => trim($productData['seo']['description'] ?? '') ?: (trim(strip_tags($productData['description'])) !== '' ? Str::limit(strip_tags($productData['description']), 155) : 'Shop ' . $productData['title'] . ' at Courtice Home Health Care in Courtice, Ontario. Call (905) 721-0004.'),
            'meta_keywords' => '',
            'brand' => $productData['vendor'] ?? null,
            'sku' => $mainVariant['sku'] ?? null,
            'product_type' => $productData['productType'] ?? null,
            'shopify_options' => $productData['options'],
            'shopify_variants' => collect($productData['variants']['edges'])->map(fn($e) => $e['node']),
            'is_available' => collect($productData['variants']['edges'])->contains(fn($v) => $v['node']['availableForSale'])
        ];

        $relatedProducts = collect();
        if (isset($productData['collections']['edges'][0])) {
            $relData = $this->shopify->query('
                query($handle: String!) {
                    collectionByHandle(handle: $handle) {
                        products(first: 20) {
                            edges {
                                node {
                                    id title handle
                                    priceRange { minVariantPrice { amount } }
                                    compareAtPriceRange { minVariantPrice { amount } }
                                    images(first: 1) { edges { node { url } } }
                                    availableForSale
                                }
                            }
                        }
                    }
                }',
                ['handle' => $product->category->slug]
            );
            $relatedProducts = collect($relData['data']['collectionByHandle']['products']['edges'] ?? [])
                ->map(fn($e) => $e['node'])
                ->filter(fn($p) => $p['handle'] !== $slug)
                ->sortByDesc(fn($p) => ($p['availableForSale'] ?? false) ? 1 : 0)
                ->take(4)
                ->map(function($p) {
                    $currentPrice = $p['priceRange']['minVariantPrice']['amount'];
                    $comparePrice = $p['compareAtPriceRange']['minVariantPrice']['amount'] ?? null;

                    return (object)[
                        'name' => $p['title'],
                        'slug' => $p['handle'],
                        'price' => ((float) $comparePrice > (float) $currentPrice) ? $comparePrice : $currentPrice,
                        'sale_price' => ((float) $comparePrice > (float) $currentPrice) ? $currentPrice : null,
                        'main_image' => $p['images']['edges'][0]['node']['url'] ?? null,
                        'is_available' => $p['availableForSale'] ?? false
                    ];
                });
        }

        $seoTitle = trim($product->meta_title ?? '') ?: $product->name;
        if (stripos($seoTitle, 'Courtice') === false) { $seoTitle .= ' | Courtice Home Health Care'; }
        $seoDesc = trim(preg_replace('/\s+/', ' ', strip_tags($product->meta_description ?? '')));
        $seo = (object) [
            'meta_title'       => $seoTitle,
            'meta_description' => $seoDesc,
            'meta_keywords'    => '',
            'og_title'         => $seoTitle,
            'og_description'   => $seoDesc,
            'og_image'         => $product->main_image,
            'canonical_url'    => url('/product-details/' . $product->slug),
        ];

        return view('pages/product-details', compact('product', 'relatedProducts', 'seo'));
    }

    public function wishlist()
    {
        return view('pages/wishlist');
    }

    public function sign_up()
    {
        return view('pages/sign-up');
    }

    public function login()
    {
        return view('pages/login');
    }

    public function blog()
    {
        $seo = SeoPage::forPage('blog');
        $blogs = \App\Models\Blog::where('visible', 1)->latest()->get();
        return view('pages/blog', compact('seo', 'blogs'));
    }




    public function blog_details($slug)
    {
        $blog = \App\Models\Blog::where('blogurl', $slug)->where('visible', 1)->firstOrFail();
        $recentBlogs = \App\Models\Blog::where('visible', 1)->where('id', '!=', $blog->id)->latest()->take(3)->get();

        $seo = (object) [
            'meta_title'       => $blog->seo_title ?: ($blog->name . ' | Courtice Home Health Care'),
            'meta_description' => $blog->seo_description ?: ($blog->shortdescription ?: Str::limit(strip_tags($blog->description ?? ''), 160)),
            'meta_keywords'    => $blog->seo_keywords,
            'og_title'         => $blog->og_title ?: $blog->name,
            'og_description'   => $blog->og_description ?: ($blog->shortdescription ?: Str::limit(strip_tags($blog->description ?? ''), 160)),
            'og_image'         => $blog->og_image ?: $blog->image1,
            'canonical_url'    => $blog->canonical_url ?: url()->current(),
        ];

        return view('pages/blog-details', compact('blog', 'recentBlogs', 'seo'));
    }

    public function contact()
    {
        $seo = SeoPage::forPage('contact');
        $services = Service::where('status', 1)
            ->where('pagecategory', 'services')
            ->orderBy('ServicesTitle')
            ->get();
        return view('pages/contact', compact('seo', 'services'));
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'subject' => ['nullable', 'string', 'max:255'],
            'service' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        ContactUs::create([
            'Firstname' => $validated['first_name'],
            'Lastname' => $validated['last_name'] ?? null,
            'Phoneno' => $validated['phone'],
            'Emailaddress' => $validated['email'],
            'Location' => null,
            'Qualification' => $validated['subject'] ?? 'Contact Request',
            'Description' => $validated['service'] ?? null,
            'Message' => $validated['message'] ?? null,
        ]);

        try {
            \Illuminate\Support\Facades\Log::info('Attempting to send contact form emails.');

            $adminEmail = config('mail.admin_email', 'support@courticehomehealthcare.com');

            $mail = \Illuminate\Support\Facades\Mail::to($adminEmail);

            $ccAddress = config('mail.cc_address') ?: env('MAIL_CC_ADDRESS') ?: 'info@courticehomehealthcare.com';
            if ($ccAddress && strcasecmp($ccAddress, $adminEmail) !== 0) {
                $mail->cc($ccAddress);
            }

            $mail->send(new ContactFormSubmitted($validated));
            \Illuminate\Support\Facades\Log::info('Admin notification email sent to: ' . $adminEmail);

            \Illuminate\Support\Facades\Mail::to($validated['email'])
                ->send(new ContactThankYou($validated));
            \Illuminate\Support\Facades\Log::info('Thank you email sent to: ' . $validated['email']);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Mail sending failed: ' . $e->getMessage(), [
                'exception' => $e
            ]);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Thank you for contacting us.']);
        }

        return back()->with('success', 'Thank you for contacting us.');
    }

    public function staticPage($slug)
    {
        $page = StaticPage::where('slug', $slug)->where('is_active', true)->firstOrFail();
        return view('pages.static_page', compact('page'));
    }

    /** Shopify tag a product needs to be listed in the shop. Null = show everything (filter off). */
    /** Valid ?tag=a,b values from the shop menu (only menu-* / seg-* tags are accepted). */
    private function menuTags(Request $request): array
    {
        $raw = (string) $request->query('tag', '');
        if ($raw === '') {
            return [];
        }
        return collect(explode(',', $raw))
            ->map(fn($t) => strtolower(trim($t)))
            ->filter(fn($t) => preg_match('/^(menu|seg)-[a-z0-9-]+$/', $t))
            ->unique()->take(6)->values()->all();
    }

    /** Storefront search query: visible tag AND (any of the menu tags). */
    private function shopSearchQuery(Request $request, ?string $visibleTag): ?string
    {
        $parts = [];
        if (config('shop.hide_out_of_stock')) {
            $parts[] = 'available_for_sale:true';
        }
        if ($visibleTag) {
            $parts[] = 'tag:' . $visibleTag;
        }
        $tags = $this->menuTags($request);
        if ($tags) {
            $parts[] = '(' . implode(' OR ', array_map(fn($t) => 'tag:' . $t, $tags)) . ')';
        }
        return $parts ? implode(' AND ', $parts) : null;
    }

    /** Heading for a menu-tag listing, taken from config/shop_menu.php. */
    private function menuTagLabel(Request $request): ?string
    {
        $tags = $this->menuTags($request);
        if (!$tags) {
            return null;
        }
        sort($tags);
        foreach (config('shop_menu.groups', []) as $group) {
            $gt = $group['tags'] ?? [];
            sort($gt);
            if ($gt && $gt === $tags) {
                return $group['label'];
            }
            foreach ($group['columns'] as $col) {
                if (!empty($col['all']) && [$col['all']] === $tags) {
                    return $col['title'];
                }
                foreach ($col['links'] as $link) {
                    if (isset($link['tags'])) {
                        $t = $link['tags'];
                        sort($t);
                        if ($t === $tags) {
                            return $link['label'];
                        }
                    }
                }
            }
        }
        return 'Shop';
    }

    private function visibleTag(): ?string
    {
        $t = trim((string) config('shop.visible_tag'));
        return preg_match('/^[A-Za-z0-9_-]+$/', $t) ? $t : null;
    }

    private function shopView(array $data)
    {
        $c = $data['category'];
        $name = $c->categoriename ?? 'Shop';
        $title = trim($c->meta_title ?? '') ?: $name;
        if (stripos($title, 'Courtice') === false) { $title .= ' | Courtice Home Health Care'; }
        $desc = trim(preg_replace('/\s+/', ' ', strip_tags($c->meta_description ?? '')));
        if ($desc === '') { $desc = 'Shop ' . $name . ' at Courtice Home Health Care in Courtice, Ontario. Call (905) 721-0004.'; }
        $first = isset($data['products']) ? $data['products']->first() : null;
        $data['seo'] = (object) [
            'meta_title'       => $title,
            'meta_description' => $desc,
            'meta_keywords'    => $c->meta_keywords ?? '',
            'og_title'         => $title,
            'og_description'   => $desc,
            'og_image'         => $first->main_image ?? null,
            'canonical_url'    => url()->current(),
        ];
        $data['breadcrumbJson'] = ($data['is_root'] ?? false) ? null : json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Shop', 'item' => url('/products')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $name, 'item' => url()->current()],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
        return view('pages/products', $data);
    }

    public function not_found()
    {
        return response()->view('pages.404', [], 404);
    }
}