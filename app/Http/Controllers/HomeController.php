<?php
namespace App\Http\Controllers;
use App\Models\Faq;
use App\Models\Service;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Carousel;
use App\Models\ClientImage;
use App\Models\SlidingText;
use App\Services\ShopifyStorefrontService;
class HomeController extends Controller
{
    public function __construct(private ShopifyStorefrontService $shopify)
    {
    }
    public function index4()
    {
        $carousels = Carousel::where(function($query) {
            $query->where('page', 'home')->orWhereNull('page');
        })->orderByDesc('id')->get();
        $aboutCarousels = Carousel::where('page', 'aboutus')->orderByDesc('id')->get();
        $clientImages = ClientImage::orderByDesc('clientid')->get();
        $featuredServices = Service::where('status', 1)
            ->whereIn('pagecategory', ['services', 'Services'])
            ->orderByDesc('created_at')
            ->take(3)
            ->get();
        $featuredProductServices = Service::where('status', 1)
            ->where('pagecategory', 'products')
            ->orderByDesc('created_at')
            ->get();
        $homeStockFilter = config('shop.hide_out_of_stock') ? ', query: "available_for_sale:true"' : '';
        $shopifyData = $this->shopify->query('{
            products(first: 8' . $homeStockFilter . ') {
                edges {
                    node {
                        id title handle
                        priceRange { minVariantPrice { amount } }
                        images(first: 1) { edges { node { url } } }
                        availableForSale
                    }
                }
            }
        }');
        $featuredProducts = collect($shopifyData['data']['products']['edges'])->map(fn($e) => (object) [
            'name' => $e['node']['title'],
            'slug' => $e['node']['handle'],
            'price' => $e['node']['priceRange']['minVariantPrice']['amount'],
            'main_image' => $e['node']['images']['edges'][0]['node']['url'] ?? null,
            'is_available' => $e['node']['availableForSale'] ?? false
        ]);
        $homeFaqs = Faq::where('page', 'home')
            ->orWhereJsonContains('page', 'home')
            ->orWhereNull('page')
            ->orderByDesc('created_at')
            ->take(4)
            ->get();
        $blogs = Blog::where('visible', 1)
            ->orderByDesc('last_updated')
            ->take(3)
            ->get();
        $slidingTexts = SlidingText::orderByDesc('id')->get();
        return view('index4', compact('featuredServices', 'featuredProductServices', 'featuredProducts', 'homeFaqs', 'blogs', 'carousels', 'aboutCarousels', 'slidingTexts', 'clientImages'));
    }

    public function preview()
    {
        // Only slides switched to Active in the admin are shown.
        $activeOnly = fn($c) => !array_key_exists('status', $c->getAttributes())
            || in_array(strtolower((string) $c->status), ['1', 'active', 'true'], true);
        $carousels = Carousel::where(function($query) {
            $query->where('page', 'home')->orWhereNull('page');
        })->orderByDesc('id')->get()->filter($activeOnly)->values();
        $blogs = Blog::where('visible', 1)->orderByDesc('last_updated')->take(3)->get();
        $seo = (object) [
            'meta_title' => 'Medical Equipment, Mobility Aids & Rentals in Oshawa | Courtice Home Health Care',
            'meta_description' => 'Hospital bed, wheelchair and walker rentals, mobility aids, braces and bathroom safety in Courtice. Serving Oshawa, Bowmanville and Whitby. Call (905) 721-0004.',
            'og_title' => 'Courtice Home Health Care - Medical Equipment and Rentals',
            'og_description' => 'Medical equipment, mobility aids and rentals in Oshawa, Courtice and Durham Region.',
            'meta_keywords' => null, 'og_image' => null, 'canonical_url' => null,
        ];
        $shopImgs = \Illuminate\Support\Facades\Cache::remember('home_shop_imgs_v2', 21600, function () {
            // One pinned product per card, in card order. Change a handle to change that card's photo.
            $handles = [
                'trillium-lite-rollator-blue',   // Walkers and rollators
                'standard-folding-cane',         // Canes
                'silver-sport-ii-wheelchair',    // Wheelchairs and lift chairs
                'orliman-sport-knee-support',    // Braces
                'ultra-sheer-compression-stockings', // Compression
                'wall-grab-bar',                 // Bath safety
            ];
            $q = '{';
            foreach ($handles as $i => $h) {
                $q .= "p{$i}: product(handle: \"{$h}\") { images(first: 1) { edges { node { url } } } } ";
            }
            $q .= '}';
            $out = array_fill(0, count($handles), null);
            try {
                $res = $this->shopify->query($q);
                foreach ($handles as $i => $h) {
                    $out[$i] = $res['data']["p{$i}"]['images']['edges'][0]['node']['url'] ?? null;
                }
            } catch (\Throwable $e) {
            }
            return $out;
        });
        $rentImgs = \Illuminate\Support\Facades\Cache::remember('home_rent_imgs_v1', 21600, function () {
            // One pinned product photo per rental card, in card order.
            $handles = [
                'hospital-bed-package-w-half-rails-mattress', // Hospital beds
                'silver-sport-ii-wheelchair',                 // Wheelchairs
                'nitro-rollator-black',                       // Walkers and rollators
                'medela-symphony-daily-rental',               // Breast pumps
            ];
            $q = '{';
            foreach ($handles as $i => $h) {
                $q .= "p{$i}: product(handle: \"{$h}\") { images(first: 1) { edges { node { url } } } } ";
            }
            $q .= '}';
            $out = array_fill(0, count($handles), null);
            try {
                $res = $this->shopify->query($q);
                foreach ($handles as $i => $h) {
                    $out[$i] = $res['data']["p{$i}"]['images']['edges'][0]['node']['url'] ?? null;
                }
            } catch (\Throwable $e) {
            }
            return $out;
        });
        $aboutCarousels = Carousel::where('page', 'aboutus')->orderByDesc('id')->get()->filter($activeOnly)->values();
        $clientImages = ClientImage::orderByDesc('clientid')->get();
        return view('home-preview', compact('carousels', 'blogs', 'seo', 'shopImgs', 'rentImgs', 'aboutCarousels', 'clientImages'));
    }}
