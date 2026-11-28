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
        $shopifyData = $this->shopify->query('{
            products(first: 8) {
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
        $carousels = Carousel::where(function($query) {
            $query->where('page', 'home')->orWhereNull('page');
        })->orderByDesc('id')->get();
        $blogs = Blog::where('visible', 1)->orderByDesc('last_updated')->take(3)->get();
        $seo = (object) [
            'meta_title' => 'Medical Equipment, Mobility Aids & Rentals in Oshawa | Courtice Home Health Care',
            'meta_description' => 'Hospital bed, wheelchair and walker rentals, mobility aids, braces and bathroom safety in Courtice. Serving Oshawa, Bowmanville and Whitby. Call (905) 721-0004.',
            'og_title' => 'Courtice Home Health Care - Medical Equipment and Rentals',
            'og_description' => 'Medical equipment, mobility aids and rentals in Oshawa, Courtice and Durham Region.',
            'meta_keywords' => null, 'og_image' => null, 'canonical_url' => null,
        ];
        $shopImgs = \Illuminate\Support\Facades\Cache::remember('home_shop_imgs_v1', 21600, function () {
            $terms = ['rollator', 'cane', 'wheelchair', 'knee brace', 'compression', 'grab bar'];
            $q = '{';
            foreach ($terms as $i => $t) {
                $q .= "p{$i}: products(first: 1, sortKey: BEST_SELLING, query: \"{$t}\") { edges { node { images(first: 1) { edges { node { url } } } } } } ";
            }
            $q .= '}';
            $out = array_fill(0, count($terms), null);
            try {
                $res = $this->shopify->query($q);
                foreach ($terms as $i => $t) {
                    $out[$i] = $res['data']["p{$i}"]['edges'][0]['node']['images']['edges'][0]['node']['url'] ?? null;
                }
            } catch (\Throwable $e) {
            }
            return $out;
        });
        return view('home-preview', compact('carousels', 'blogs', 'seo', 'shopImgs'));
    }}
