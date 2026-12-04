@extends('layouts.layout3')
@section('title', ($product->meta_title ?: $product->name) . ' | Courtice Home Health Care')
@section('meta_description', $product->meta_description)
@section('meta_keywords', $product->meta_keywords)

@php
    $css = '<link rel="stylesheet" href="' . asset('assets/css/module-css/sliding-text.css') . '"/>
                                        <link rel="stylesheet" href="' . asset('assets/css/module-css/newsletter.css') . '"/>
                                        <link rel="stylesheet" href="' . asset('assets/css/module-css/why-choose.css') . '"/>
                                        <link rel="stylesheet" href="' . asset('assets/css/module-css/appiontment.css') . '"/>
                                        <link rel="stylesheet" href="' . asset('assets/css/module-css/counter.css') . '"/>
                                        <link rel="stylesheet" href="' . asset('assets/css/module-css/error-page.css') . '"/>
                                        <link rel="stylesheet" href="' . asset('assets/css/module-css/shop.css') . '"/>
                                        <link rel="stylesheet" href="' . asset('assets/css/module-css/page-header.css') . '"/>';

@endphp
@php
    $title = $product->name;
    $subtitle = 'Product Details';
@endphp
@section('content')

    @php
        $hcPrice = (float) ($product->sale_price ?: $product->price);
        $hcLimit = (float) config('shop.online_max_price', 300);
        $hcOver = $hcPrice > $hcLimit;
        $hcWas = $product->sale_price ? (float) $product->price : 0;
        $hcVariant0 = collect($product->shopify_variants)->first();
        $hcCurrency = data_get($hcVariant0, 'price.currencyCode', 'CAD');
        $hcImages = collect([$product->main_image])->merge($product->images->pluck('image'))->filter()->unique()->values()->all();
        $hcSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->name,
            'url' => $seo->canonical_url,
        ];
        $hcDesc = trim(strip_tags((string) $product->description));
        if ($hcDesc !== '') { $hcSchema['description'] = \Illuminate\Support\Str::limit($hcDesc, 300); }
        if (!empty($hcImages)) { $hcSchema['image'] = $hcImages; }
        if (!empty($product->brand)) { $hcSchema['brand'] = ['@type' => 'Brand', 'name' => $product->brand]; }
        if (!empty($product->sku)) { $hcSchema['sku'] = $product->sku; }
        if ($hcPrice > 0) {
            $hcSchema['offers'] = [
                '@type' => 'Offer',
                'url' => $seo->canonical_url,
                'price' => number_format($hcPrice, 2, '.', ''),
                'priceCurrency' => $hcCurrency,
                'availability' => $product->is_available ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            ];
        }
        $hcCrumbs = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Shop', 'item' => route('collections')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $product->category->categoriename, 'item' => route('products', $product->category->slug)],
                ['@type' => 'ListItem', 'position' => 4, 'name' => $product->name],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($hcSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    <script type="application/ld+json">{!! json_encode($hcCrumbs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>

    <x-strickyHeaderThree />

    <!--Slim breadcrumb Start-->
    <nav class="hc-crumbs" aria-label="Breadcrumb">
        <div class="container">
            <a href="{{ url('/') }}">Home</a><span>/</span><a href="{{ route('collections') }}">Shop</a><span>/</span><a href="{{ route('products', $product->category->slug) }}">{{ $product->category->categoriename }}</a><span>/</span><strong>{{ $product->name }}</strong>
        </div>
    </nav>
    <style>
        .hc-crumbs { background: #f8f9fb; border-bottom: 1px solid #eef0f3; padding: 14px 0; font-size: 14px; color: #6b7280; }
        .hc-crumbs .container { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
        .hc-crumbs a { color: #4a5568; text-decoration: none; }
        .hc-crumbs a:hover { color: #00bdd6; }
        .hc-crumbs span { color: #c4c9d2; }
        .hc-crumbs strong { color: #0d2137; font-weight: 700; }
        .product-details { padding-top: 35px !important; }
        .product-details .container, .product-description .container, .related-products .container, .hc-crumbs .container { max-width: min(1560px, 94%); }
    </style>
    <!--Slim breadcrumb End-->
    @if(count($hcImages) <= 1)
        <style>
            .product-details__nav, .product-details__thumb-box { display: none !important; }
        </style>
    @endif

    <!--Start Product Details-->
    <section class="product-details">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-xl-6">
                    <div class="product-details__left">
                        <div class="product-details__left-inner">
                            <div class="product-details__content-box">
                                <div class="swiper swiper-container" id="shop-details-one__carousel"
                                    style="overflow: hidden; border-radius: 12px; border: 1px solid #ebebeb; position: relative; width: 100%;">
                                    <div class="swiper-wrapper">
                                        @if($product->main_image)
                                            <div class="swiper-slide">
                                                <div class="product-details__img"
                                                    style="height: 500px; background: #fff; display: flex; align-items: center; justify-content: center;">
                                                    <img src="{{ $product->main_image }}" alt="{{ $product->main_image_alt ?: $product->name }}"
                                                        style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                                </div>
                                            </div>
                                        @endif
                                        @foreach($product->images as $gallery)
                                            <div class="swiper-slide">
                                                <div class="product-details__img"
                                                    style="height: 500px; background: #fff; display: flex; align-items: center; justify-content: center;">
                                                    <img src="{{ $gallery->image }}" alt="{{ $gallery->alt ?: $product->name }}"
                                                        style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="product-details__nav">
                                    <div class="swiper-button-prev" id="product-details__swiper-button-prev"
                                        style="width: 44px; height: 44px; background: rgba(73, 49, 116, 0.85); border-radius: 50%; color: #fff; display: flex; align-items: center; justify-content: center; left: 10px;">
                                        <i class="fa fa-chevron-left" style="font-size: 14px;"></i>
                                    </div>
                                    <div class="swiper-button-next" id="product-details__swiper-button-next"
                                        style="width: 44px; height: 44px; background: rgba(73, 49, 116, 0.85); border-radius: 50%; color: #fff; display: flex; align-items: center; justify-content: center; right: 10px;">
                                        <i class="fa fa-chevron-right" style="font-size: 14px;"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="product-details__thumb-box" style="margin-top: 15px;">
                                <div class="swiper swiper-container" id="shop-details-one__thumb"
                                    style="overflow: hidden; width: 100%;">
                                    <div class="swiper-wrapper">
                                        @if($product->main_image)
                                            <div class="swiper-slide">
                                                <div class="product-details__thumb-img"
                                                    style="border: 1px solid #ebebeb; border-radius: 8px; overflow: hidden; height: 100px; width: 100px; cursor: pointer;">
                                                    <img src="{{ $product->main_image }}" alt="{{ $product->main_image_alt ?: $product->name }}"
                                                        style="height: 100%; width: 100%; object-fit: cover;">
                                                </div>
                                            </div>
                                        @endif
                                        @foreach($product->images as $gallery)
                                            <div class="swiper-slide">
                                                <div class="product-details__thumb-img"
                                                    style="border: 1px solid #ebebeb; border-radius: 8px; overflow: hidden; height: 100px; width: 100px; cursor: pointer;">
                                                    <img src="{{ $gallery->image }}" alt="{{ $gallery->alt ?: $product->name }}"
                                                        style="height: 100%; width: 100%; object-fit: cover;">
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="hc-leftcard">
                            @php
                    $hcParts = preg_split('/(<h2[^>]*>.*?<\/h2>)/is', (string) $product->description_html, -1, PREG_SPLIT_DELIM_CAPTURE);
                    $hcSections = [];
                    $hcIntro = trim($hcParts[0] ?? '');
                    for ($i = 1; $i < count($hcParts); $i += 2) {
                        $t = trim(strip_tags($hcParts[$i] ?? ''));
                        $body = trim($hcParts[$i + 1] ?? '');
                        if (mb_strlen($t) > 60) { $body = '<p><strong>' . e($t) . '</strong></p>' . $body; $t = 'Product Details & Usage'; }
                        if ($t !== '' && $body !== '') { $hcSections[] = ['title' => $t, 'body' => $body]; }
                    }
                    if (empty($hcSections) && $hcIntro !== '') {
                        $hcSections[] = ['title' => 'Product Details & Usage', 'body' => $hcIntro];
                        $hcIntro = '';
                    }
                @endphp
                <div class="hc-acc">
                    @if($hcIntro !== '')
                        <div class="hc-acc__intro product-details__description-content">{!! $hcIntro !!}</div>
                    @endif
                    @foreach($hcSections as $n => $sec)
                        <details class="hc-acc__item" {{ $n === 0 ? 'open' : '' }}>
                            <summary>{{ $sec['title'] }}</summary>
                            <div class="hc-acc__body product-details__description-content">{!! $sec['body'] !!}</div>
                        </details>
                    @endforeach
                    <details class="hc-acc__item">
                        <summary>Shipping &amp; Pick-up</summary>
                        <div class="hc-acc__body product-details__description-content">
                            <p>Pick up at our Courtice store (1423 King St E, Unit 5) or call <a href="tel:+19057210004">(905) 721-0004</a> to ask about delivery. Shipping options and costs are confirmed at checkout. For return questions, please call or visit us before purchasing hygiene items.</p>
                        </div>
                    </details>
                    <details class="hc-acc__item">
                        <summary>Important Information</summary>
                        <div class="hc-acc__body product-details__description-content">
                            <p>This information is not a substitute for professional medical advice. Talk to your doctor, therapist or healthcare provider about the right product for you, and follow the manufacturer's instructions.</p>
                        </div>
                    </details>
                </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-xl-6">
                    <div class="product-details__right{{ $hcOver ? ' hc-over' : '' }}">
                        <div class="product-details__top">
                            <div class="hc-badges">
                                @if($product->is_available && $hcPrice > 0 && !$hcOver)
                                    <span class="hc-badge hc-badge--buy">Buy online</span>
                                @else
                                    <span class="hc-badge hc-badge--call">Call or visit to buy</span>
                                @endif
                                <span class="hc-badge hc-badge--try">Try at our store</span>
                            </div>
                            <h1 class="product-details__title"
                                style="font-size: 32px; font-weight: 800; color: #061738; margin-bottom: 5px;">
                                {{ $product->name }}
                            </h1>
                            @php
                                $hcBrand = trim((string) $product->brand);
                                $hcShowBrand = $hcBrand !== '' && stripos($hcBrand, 'courtice') === false;
                                $hcSku = trim((string) ($product->sku ?? ''));
                            @endphp
                            @if($hcShowBrand || $hcSku !== '')
                                <div class="hc-meta">
                                    @if($hcShowBrand)<span>Brand: <strong>{{ $hcBrand }}</strong></span>@endif
                                    @if($hcSku !== '')<span>SKU: <strong>{{ $hcSku }}</strong></span>@endif
                                </div>
                            @endif
                            <div class="product-details__price-box" style="margin-bottom: 20px;">
                                @if($hcPrice > 0)
                                    <span id="productPrice"
                                        style="font-size: 28px; font-weight: 700; color: #00bdd6;">${{ number_format($hcPrice, 2) }}</span>
                                    @if($hcWas > $hcPrice)
                                        <span
                                            style="font-size: 18px; color: #999; text-decoration: line-through; margin-left: 10px;">${{ number_format($hcWas, 2) }}</span>
                                    @endif
                                @else
                                    <span id="productPrice"
                                        style="font-size: 24px; font-weight: 700; color: #0d2137;">Call (905) 721-0004 for price</span>
                                @endif
                            </div>
                            <div class="availability-status" style="margin-bottom: 25px; display: inline-flex; align-items: center; gap: 8px; padding: 6px 15px; border-radius: 30px; font-size: 14px; {{ $product->is_available ? 'background: #e8f5e9; color: #2e7d32;' : 'background: #ffebee; color: #ff4d4f;' }}">
                                @if($product->is_available)
                                    <i class="fa fa-check-circle"></i> <strong>In Stock</strong>
                                @else
                                    <i class="fa fa-times-circle"></i> <strong>Currently Out of Stock</strong>
                                @endif
                            </div>
                        </div>
                        <div class="product-details__content"
                            style="border-top: 1px solid #f0f0f0; border-bottom: 1px solid #f0f0f0; padding: 25px 0; margin-bottom: 30px;">
                            <p class="product-details__content-text1"
                                style="font-size: 16px; line-height: 1.7; color: #666; margin-bottom: 0;">
                                {{ $product->small_description }}
                            </p>
                            <!-- <div
                                        style="display: flex; gap: 20px; align-items: center; color: #061738; font-size: 14px; font-weight: 600;">
                                        <span><i class="fa fa-check-circle" style="color: #2e7d32;"></i> In Stock</span>
                                        <span><i class="fa fa-truck" style="color: #00bdd6;"></i> Fast Delivery</span>
                                    </div> -->
                        </div>
                        <div class="product-details__options" style="margin-top: 20px;">
                            @foreach($product->shopify_options as $option)
                                @if($option['name'] !== 'Title')
                                    <div class="option-group" style="margin-bottom: 20px;">
                                        <h5 style="font-size: 16px; font-weight: 700; margin-bottom: 10px; color: #061738;">
                                            {{ $option['name'] }}
                                        </h5>
                                        <div class="option-values" style="display: flex; gap: 10px; flex-wrap: wrap;">
                                            @foreach($option['values'] as $value)
                                                <button type="button" class="option-btn"
                                                    onclick="selectOption({{ json_encode($option['name']) }}, {{ json_encode($value) }}, this)"
                                                    style="padding: 8px 18px; border: 2px solid #ebebeb; border-radius: 6px; background: #fff; color: #666; font-weight: 600; cursor: pointer; transition: all 0.3s ease;">
                                                    {{ $value }}
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        @if($product->is_available && $hcPrice > 0)
                            <div class="product-details__quantity"
                                style="margin-top: 30px; margin-bottom: 30px; display: flex !important; align-items: center !important; gap: 20px !important;">
                                <h5 style="font-size: 16px; font-weight: 700; margin: 0; color: #061738;">Quantity</h5>
                                <div class="quantity-box"
                                    style="display: flex !important; align-items: center !important; justify-content: space-between !important; background: #fff !important; border-radius: 50px !important; padding: 6px !important; border: 1px solid #e0e0e0 !important; box-shadow: 0 4px 15px rgba(0,0,0,0.06) !important; width: 155px !important; height: 54px !important; flex-shrink: 0 !important; user-select: none !important; margin: 0 !important;">
                                    
                                    <!-- Minus Action -->
                                    <div onclick="changeQty(-1)"
                                        style="width: 42px !important; height: 42px !important; background: #493174 !important; color: #fff !important; font-size: 20px !important; font-weight: 800 !important; cursor: pointer !important; border-radius: 50% !important; display: flex !important; align-items: center !important; justify-content: center !important; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 3px 10px rgba(73, 49, 116, 0.25) !important; line-height: 1 !important;">
                                        <i class="fa fa-minus"></i>
                                    </div>
                                    
                                    <input type="text" id="quantity" value="1" readonly
                                        style="width: 45px !important; text-align: center !important; border: none !important; background: transparent !important; font-weight: 800 !important; font-size: 20px !important; color: #061738 !important; outline: none !important; padding: 0 !important; margin: 0 !important; pointer-events: none !important;">
                                    
                                    <!-- Plus Action -->
                                    <div onclick="changeQty(1)"
                                        style="width: 42px !important; height: 42px !important; background: #493174 !important; color: #fff !important; font-size: 18px !important; font-weight: 800 !important; cursor: pointer !important; border-radius: 50% !important; display: flex !important; align-items: center !important; justify-content: center !important; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 3px 10px rgba(73, 49, 116, 0.25) !important; line-height: 1 !important;">
                                        <i class="fa fa-plus"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="product-details__buttons-boxes" style="margin-top: 40px;">
                                <div class="product-details__buttons-1" style="display: flex; gap: 15px; flex-wrap: wrap;">
                                    <button type="button" onclick="addToCart()" class="thm-btn btn-add-to-cart"
                                        style="flex: 1; min-width: 200px; height: 55px; background: #fff; border: 2px solid #493174; color: #493174; border-radius: 12px; font-weight: 700; transition: all 0.3s ease; box-shadow: 0 4px 10px rgba(73, 49, 116, 0.12);">
                                        <span class="fa fa-shopping-cart" style="margin-right: 8px;"></span> Add to Cart
                                    </button>
                                    <button type="button" onclick="buyNow()" class="thm-btn btn-buy-now"
                                        style="flex: 1; min-width: 200px; height: 55px; background: #0d1e3b; border: 2px solid #0d1e3b; color: #fff; border-radius: 12px; font-weight: 700; transition: all 0.3s ease; box-shadow: 0 4px 10px rgba(13, 30, 59, 0.2);">
                                        Buy Now <span class="icon-right-arrow"></span>
                                    </button>
                                </div>
                            </div>
                        @else
                            <div class="product-details__buttons-boxes" style="margin-top: 40px;">
                                <div class="product-details__buttons-1" style="display: flex; gap: 15px; flex-wrap: wrap;">
                                    @if($product->is_available)
                                        <a href="tel:+19057210004" class="thm-btn" style="flex: 1; min-width: 200px; height: 55px; line-height: 51px; text-align: center; background: #0d1e3b; border: 2px solid #0d1e3b; color: #fff; border-radius: 12px; font-weight: 700; text-decoration: none;">Call (905) 721-0004 to order</a>
                                    @else
                                    <button type="button" class="thm-btn" disabled
                                        style="flex: 1; min-width: 200px; height: 55px; background: #ccc; border: 2px solid #ccc; color: #fff; border-radius: 12px; font-weight: 700; cursor: not-allowed;">
                                        Currently Out of Stock
                                    </button>
                                    @endif
                                </div>
                            </div>
                        @endif


                        <div class="hc-instore">
                            <strong>Best chosen in person</strong>
                            <p>Items over ${{ number_format($hcLimit, 0) }} are sold in our Courtice store, so our team can fit, demonstrate and help you choose the right one. The price above is the price you pay in store.</p>
                            <ul>
                                <li><i class="fa fa-map-marker-alt"></i> 1423 King St E, Unit 5, Courtice</li>
                                <li><i class="fa fa-clock"></i> Mon-Fri 9-5 &middot; Sat 11-2 &middot; Sun closed</li>
                                <li><i class="fa fa-phone"></i> <a href="tel:+19057210004">(905) 721-0004</a></li>
                            </ul>
                            <a class="hc-instore-btn" href="tel:+19057210004">Call the store</a>
                            <a class="hc-instore-btn alt" target="_blank" rel="noopener" href="https://www.google.com/maps/dir/?api=1&destination=1423+King+St+E+Unit+5+Courtice+ON">Get directions</a>
                        </div>
                        <div id="cartMessage"
                            style="margin-top: 15px; display: none; padding: 10px 15px; border-radius: 6px; font-weight: 600;">
                        </div>
                        <div class="hc-help">
                            <strong>Questions about this product?</strong>
                            Call our Courtice team at <a href="tel:+19057210004">(905) 721-0004</a> or visit us at 1423 King St E, Unit 5, Courtice.
                        </div>
                        <div class="product-details__social">
                            <div class="title">
                                <h3 style="font-size: 18px; font-weight: 700; color: #061738; margin-bottom: 15px;">Share with friends:</h3>
                            </div>
                            <div class="product-details__social-link" style="display: flex; gap: 12px;">
                                @php
                                    $shareUrl = urlencode(request()->fullUrl());
                                    $shareTitle = urlencode($product->name);
                                    $shareImage = urlencode($product->main_image);
                                @endphp
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" class="share-icon fb" title="Share on Facebook"><span class="fab fa-facebook-f"></span></a>
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener" class="share-icon in" title="Share on LinkedIn"><span class="fab fa-linkedin-in"></span></a>
                                <a href="https://www.instagram.com/courticehomehealth/" target="_blank" rel="noopener" class="share-icon ins" title="Follow us on Instagram"><span class="fab fa-instagram"></span></a>
                            </div>
                        </div>

                        <style>
                            .share-icon {
                                width: 40px;
                                height: 40px;
                                border-radius: 50%;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                color: #fff !important;
                                transition: all 0.3s ease;
                                font-size: 16px;
                                text-decoration: none !important;
                            }
                            .share-icon.fb { background: #3b5998; }
                            .share-icon.in { background: #0077b5; }
                            .share-icon.tw { background: #1da1f2; }
                            .share-icon.pin { background: #bd081c; }
                            .share-icon.wa { background: #25d366; }
                            .share-icon.ins { background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); }
                            .share-icon:hover {
                                transform: translateY(-3px);
                                box-shadow: 0 5px 15px rgba(0,0,0,0.2);
                                filter: brightness(1.1);
                            }
                        </style>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--End Product Details-->

    

    <!-- Start Related Products -->
    @if($relatedProducts->count() > 0)
        <section class="related-products">
            <div class="container">
                <div class="related-products__title">
                    <h3>Related Products</h3>
                </div>
                <div class="row">
                    <div class="related-products__carousel owl-carousel owl-theme owl-dot-style1">
                        @foreach($relatedProducts as $related)
                            <!--Product All Single Start-->
                            <div class="single-product-style1 instyle--2">
                                <div class="single-product-style1__img">
                                    @if($related->main_image)
                                        <img src="{{ $related->main_image }}" alt="{{ $related->name }}">
                                    @else
                                        <img src="{{ asset('assets/images/resources/no-image.jpg') }}" alt="No Image">
                                    @endif
                                    @if(!$related->is_available)
                                        <div class="out-of-stock-badge-related">Out of Stock</div>
                                    @endif
                                    @if(((float) ($related->sale_price ?? 0) ?: (float) $related->price) > (float) config('shop.online_max_price', 300))
                                        <div class="hc-store-badge-related">Visit store to buy</div>
                                    @endif
                                    <ul class="single-product-style1__info">
                                        <li>
                                            <a href="{{ route('product-details', $related->slug) }}" title="View Details">
                                                <i class="fa fa-regular fa-eye"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="single-product-style1__content">
                                    <div class="single-product-style1__content-left">
                                        <h4>
                                            <a href="{{ route('product-details', $related->slug) }}">
                                                {{ $related->name }}
                                            </a>
                                        </h4>
                                        <p>
                                            @if(isset($related->sale_price) && $related->sale_price)
                                                <span
                                                    style="text-decoration: line-through; opacity: 0.6; margin-right: 5px;">${{ number_format($related->price, 2) }}</span>
                                                <span
                                                    style="color: #00bdd6; font-weight: 700;">${{ number_format($related->sale_price, 2) }}</span>
                                            @else
                                                {{ (float) $related->price > 0 ? '$' . number_format($related->price, 2) : 'Call for price' }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <!--Product All Single End-->
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif
    <!-- End Related Products -->

    <style>
        .option-btn.active {
            border-color: #00bdd6 !important;
            background: #493174 !important;
            color: #fff !important;
        }

        .btn-add-to-cart:hover {
            background: #493174 !important;
            color: #fff !important;
            transform: translateY(-2px);
        }

        .btn-buy-now:hover {
            background: #1a2a4d !important;
            transform: translateY(-2px);
        }

        .option-btn:hover {
            border-color: #00bdd6 !important;
            color: #00bdd6 !important;
        }

        .related-products__carousel .single-product-style1__img img {
            height: 280px !important;
            object-fit: cover !important;
            width: 100% !important;
        }

        .single-product-style1__img img {
            opacity: 1 !important;
            transform: none !important;
            filter: none !important;
            position: relative !important;
        }

        /* Fix for broken single-product-style1 hover effect if only one image */
        .single-product-style1:hover .single-product-style1__img img {
            opacity: 1 !important;
            transform: none !important;
            filter: none !important;
        }

        /* Product description + help box */
        .product-details__description-content { font-size: 17px; line-height: 1.8; color: #4a5568; }
        .product-details__description-content h2,
        .product-details__description-content h3,
        .product-details__description-content h4 { color: #0d2137; font-weight: 800; margin: 28px 0 12px; }
        .product-details__description-content p { margin: 0 0 16px; }
        .product-details__description-content ul,
        .product-details__description-content ol { padding-left: 22px; margin: 0 0 18px; }
        .product-details__description-content li { margin-bottom: 6px; }
        .product-details__description-content table { width: 100%; border-collapse: collapse; margin: 0 0 20px; }
        .product-details__description-content th,
        .product-details__description-content td { border: 1px solid #e5e7eb; padding: 10px 12px; text-align: left; }
        .product-details__description-content th { background: #f8f9fb; color: #0d2137; }
        .hc-help { margin: 28px 0 25px; padding: 16px 20px; background: #f8f9fb; border-left: 4px solid #00bdd6; border-radius: 6px; font-size: 15px; line-height: 1.7; color: #4a5568; }
        .hc-help strong { display: block; color: #0d2137; margin-bottom: 2px; }
        .hc-help a { color: #0a7ac2; font-weight: 700; }

        /* Swiper Gallery Layout Fix */
        .product-details__left-inner {
            display: flex;
            flex-direction: column;
            gap: 0px;
            align-items: center;
            position: relative;
        }

        .product-details__content-box {
            width: 100%;
            position: relative;
            min-width: 0;
        }

        .product-details__thumb-box {
            width: 100%;
            flex-shrink: 0;
            min-width: 0;
        }

        .product-details__img {
            width: 100%;
        }

        .swiper-slide {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #shop-details-one__thumb .swiper-slide {
            width: auto !important;
        }

        .swiper-slide-thumb-active .product-details__thumb-img {
            border-color: #00bdd6 !important;
            border-width: 2px !important;
        }

        @media (max-width: 767px) {
            .product-details__img {
                height: 350px !important;
            }
        }

        .out-of-stock-badge-related {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #ff4d4f;
            color: #fff;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            z-index: 2;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
    </style>

    <script>
        const variants = @json($product->shopify_variants);
        let selectedOptions = {};
        let currentQty = 1;

        function selectOption(name, value, btn) {
            selectedOptions[name] = value;

            // Update button styles
            const group = btn.closest('.option-values');
            group.querySelectorAll('.option-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            updateVariantInfo();
        }

        function updateVariantInfo() {
            const variant = getCurrentVariant();
            if (variant) {
                const price = parseFloat(variant.price.amount);
                if (price > 0) { document.getElementById('productPrice').textContent = '$' + (price * currentQty).toLocaleString('en-CA', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
            }
        }

        const HC_LIMIT = {{ json_encode($hcLimit) }};
        function hcApplyLimit() {
            const v = getCurrentVariant();
            const p = v ? parseFloat(v.price.amount) : 0;
            const box = document.querySelector('.product-details__right');
            if (box) box.classList.toggle('hc-over', p > HC_LIMIT);
        }
        const hcOrigUpdate = updateVariantInfo;
        updateVariantInfo = function () { hcOrigUpdate(); hcApplyLimit(); };

        function changeQty(amt) {
            currentQty = Math.max(1, currentQty + amt);
            document.getElementById('quantity').value = currentQty;
            updateVariantInfo();
        }

        function getCurrentVariant() {
            // If only one variant, return it
            if (variants.length === 1) return variants[0];

            // Match selected options
            return variants.find(v =>
                v.selectedOptions.every(opt => selectedOptions[opt.name] === opt.value)
            ) || variants[0];
        }

        function addToCart() {
            const variant = getCurrentVariant();
            const btn = event.currentTarget;
            if (!btn) return;
            btn.disabled = true;
            const oldHtml = btn.innerHTML;
            btn.innerHTML = 'Adding...';

            fetch('{{ route("cart.add") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    variantId: variant.id,
                    quantity: currentQty,
                    title: {!! json_encode($product->name, JSON_HEX_TAG) !!},
                    price: variant.price.amount,
                    image: {!! json_encode($product->main_image, JSON_HEX_TAG) !!}
                })
            })
                .then(r => r.json())
                .then(data => {
                    btn.disabled = false;
                    btn.innerHTML = oldHtml;

                    const msg = document.getElementById('cartMessage');
                    msg.style.display = 'block';
                    if (data.success) {
                        msg.style.background = '#e8f5e9';
                        msg.style.color = '#2e7d32';
                        msg.innerHTML = '&#10003; Product added! <a href="/cart" style="font-weight:bold; color:#1E3A5F; text-decoration:underline; margin-left:8px;">View Cart &rarr;</a>';
                    } else {
                        msg.style.background = '#ffebee';
                        msg.style.color = '#c62828';
                        msg.innerHTML = data.error || 'Failed to add product to cart.';
                    }
                })
                .catch(err => {
                    btn.disabled = false;
                    btn.innerHTML = oldHtml;
                    console.error(err);
                });
        }

        function buyNow() {
            const variant = getCurrentVariant();
            const msg = document.getElementById('cartMessage');
            fetch('{{ route("cart.buy-now") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ variantId: variant.id, quantity: currentQty })
            })
            .then(r => r.json())
            .then(data => {
                if (data.url) {
                    window.location.href = data.url;
                } else if (msg) {
                    msg.style.display = 'block';
                    msg.style.background = '#fff8e6';
                    msg.style.color = '#7a5d00';
                    msg.innerHTML = data.error || 'Unable to start checkout. Please try again.';
                }
            })
            .catch(() => {
                if (msg) {
                    msg.style.display = 'block';
                    msg.style.background = '#ffebee';
                    msg.style.color = '#c62828';
                    msg.innerHTML = 'Unable to start checkout. Please try again.';
                }
            });
        }

        // Initialize first options if available
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.option-group').forEach(group => {
                const firstBtn = group.querySelector('.option-btn');
                if (firstBtn) firstBtn.click();
            });

            // Related Products Carousel Initialization
            if (typeof $ !== 'undefined' && $('.related-products__carousel').length) {
                $('.related-products__carousel').owlCarousel({
                    loop: true,
                    margin: 30,
                    nav: false,
                    dots: true,
                    smartSpeed: 500,
                    autoplay: true,
                    autoplayTimeout: 5000,
                    responsive: {
                        0: { items: 1 },
                        600: { items: 2 },
                        1000: { items: 4 }
                    }
                });
            }

            // Swiper Initialization for main product images
            if (typeof Swiper !== 'undefined') {
                var shopDetailsThumb = document.querySelector('#shop-details-one__thumb') ? new Swiper('#shop-details-one__thumb', {
                    slidesPerView: 'auto',
                    spaceBetween: 10,
                    freeMode: true,
                    watchSlidesVisibility: true,
                    watchSlidesProgress: true,
                    direction: 'horizontal',
                }) : null;
                var hcMulti = document.querySelectorAll('#shop-details-one__carousel .swiper-slide').length > 1;
                var shopDetailsCarousel = new Swiper('#shop-details-one__carousel', {
                    slidesPerView: 1,
                    spaceBetween: 0,
                    allowTouchMove: hcMulti,
                    navigation: {
                        nextEl: '#product-details__swiper-button-next',
                        prevEl: '#product-details__swiper-button-prev',
                    },
                    thumbs: shopDetailsThumb ? { swiper: shopDetailsThumb } : undefined
                });
            }
        });
    </script>

    <x-footerThree />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
<style>
    /* Courtice shop look: soft brand tints, depth and a gentle teal glow */
    .product-details, .product-description, .related-products { background: #f6f4fc !important; }
    .hc-crumbs { background: #fff !important; border-bottom: 1px solid #e6e1f5 !important; }
    .product-details__right { background: #fff; border: 1px solid #ebe7f7; border-radius: 20px; padding: 28px 32px; box-shadow: 0 8px 24px rgba(46,42,79,.08); }
    #shop-details-one__carousel { border-color: #ebe7f7 !important; box-shadow: 0 8px 24px rgba(46,42,79,.08); }
    .product-details__price-box #productPrice { background: #e3f8fc; color: #0089a0 !important; padding: 2px 16px; border-radius: 999px; display: inline-block; }
    .product-details__description { background: #fff; border-radius: 20px; padding: 10px 30px 30px; box-shadow: 0 8px 24px rgba(46,42,79,.08); }
    .hc-help { background: #f1f9fc; }
    .hc-instore { display: none; margin: 8px 0 22px; padding: 18px 20px; background: #fff7e6; border: 1px solid #f3d9a4; border-left: 4px solid #e0a100; border-radius: 10px; color: #4a3b00; font-size: 15px; line-height: 1.6; }
    .hc-instore strong { display: block; color: #0d2137; font-size: 17px; margin-bottom: 4px; }
    .hc-instore p { margin: 0 0 10px; }
    .hc-instore ul { list-style: none; padding: 0; margin: 0 0 14px; }
    .hc-instore li i { width: 20px; color: #0089a0; }
    .hc-instore a { color: #0a7ac2; font-weight: 700; }
    .hc-instore .hc-instore-btn { display: inline-block; padding: 10px 20px; margin: 0 8px 6px 0; background: #0d1e3b; color: #fff; border-radius: 10px; text-decoration: none; }
    .hc-instore .hc-instore-btn.alt { background: #fff; color: #0d1e3b; border: 2px solid #0d1e3b; padding: 8px 18px; }
    .product-details__right.hc-over .hc-instore { display: block; }
    .hc-store-badge-related { position: absolute; top: 10px; left: 10px; z-index: 2; background: #fff7e6; color: #8a5a00; border: 1px solid #f3d9a4; border-radius: 999px; padding: 4px 10px; font-size: 11px; font-weight: 700; }
    .product-details__right.hc-over .product-details__quantity,
    .product-details__right.hc-over .product-details__buttons-boxes { display: none !important; }
    /* Product page redesign: purple/white, badges, accordions */
    .hc-badges { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 12px; }
    .hc-badge { font-size: 12px; font-weight: 700; padding: 5px 12px; border-radius: 999px; }
    .hc-badge--buy { background: #ffd23f; color: #3a2b00; }
    .hc-badge--call { background: #fff7e6; color: #8a5a00; border: 1px solid #f3d9a4; }
    .hc-badge--try { background: #f1ecfa; color: #493174; }
    .hc-meta { display: flex; gap: 20px; flex-wrap: wrap; font-size: 14px; color: #5b5473; margin-bottom: 12px; }
    .hc-meta strong { color: #1d1830; }
    .product-details__price-box #productPrice { background: #f1ecfa !important; color: #493174 !important; }
    .option-btn.active { border-color: #493174 !important; background: #493174 !important; color: #fff !important; }
    .option-btn:hover { border-color: #493174 !important; color: #493174 !important; }
    .option-btn.active:hover { color: #fff !important; }
    .btn-add-to-cart { border-color: #493174 !important; color: #493174 !important; box-shadow: none !important; }
    .btn-add-to-cart:hover { background: #493174 !important; color: #fff !important; }
    .quantity-box > div { background: #493174 !important; box-shadow: none !important; }
    .hc-help { border-left-color: #493174 !important; background: #f6f4fc !important; }
    .hc-crumbs a:hover { color: #493174 !important; }
    .hc-acc__intro { margin-bottom: 8px; }
    .hc-acc__item { border-top: 1px solid #e6e1f5; }
    .hc-acc__item:last-child { border-bottom: 1px solid #e6e1f5; }
    .hc-acc__item summary { list-style: none; cursor: pointer; display: flex; justify-content: space-between; align-items: center; padding: 20px 4px; font-size: 18px; font-weight: 700; color: #0d1e3b; }
    .hc-acc__item summary::-webkit-details-marker { display: none; }
    .hc-acc__item summary::after { content: "+"; font-size: 24px; color: #493174; font-weight: 400; }
    .hc-acc__item[open] summary::after { content: "\2212"; }
    .hc-acc__body { padding: 0 4px 22px; }
    /* Wow pass: purple hero band, floating cards, bigger type */
    .product-details { background: linear-gradient(180deg, #3a2660 0, #493174 300px, #f6f4fc 300px) !important; padding-bottom: 50px !important; }
    .hc-crumbs { background: #3a2660 !important; border-bottom: 0 !important; }
    .hc-crumbs, .hc-crumbs a, .hc-crumbs span { color: #d9cdf2 !important; }
    .hc-crumbs strong { color: #fff !important; }
    .hc-crumbs a:hover { color: #ffd23f !important; }
    #shop-details-one__carousel { border: 0 !important; border-radius: 20px !important; box-shadow: 0 18px 50px rgba(20,10,50,.28) !important; }
    .product-details__right { border: 0 !important; border-radius: 20px !important; box-shadow: 0 18px 50px rgba(20,10,50,.28) !important; padding: 32px 36px !important; }
    .product-details__title { font-size: 34px !important; line-height: 1.2 !important; }
    .product-details__price-box #productPrice { font-size: 34px !important; padding: 4px 20px !important; }
    .hc-leftcard { margin-top: 26px; background: #fff; border-radius: 20px; padding: 8px 28px 14px; box-shadow: 0 10px 30px rgba(46,42,79,.12); }
    .hc-leftcard .hc-acc__intro { padding-top: 18px; }
    .related-products { background: #fff !important; }
    .hc-acc__item:not([open]) > .hc-acc__body { display: none !important; }
    .hc-acc__body h3, .hc-acc__body h4 { color: #0d1e3b; font-weight: 700; margin: 18px 0 8px; }
    .hc-acc__body h3 { font-size: 18px; } .hc-acc__body h4 { font-size: 16px; }
    .related-products { padding-top: 70px !important; }
</style>
@endsection