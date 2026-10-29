@extends('layouts.layout3')
@section('title', 'Home Four || Careon || Careon Laravel Template')
@php
    $css = '<link rel="stylesheet" href="' . asset('assets/css/module-css/sliding-text.css') . '"/>
                                                                                                                                    <link rel="stylesheet" href="' . asset('assets/css/twentytwenty.css') . '"/>
                                                                                                                                    <link rel="stylesheet" href="' . asset('assets/css/module-css/newsletter.css') . '"/>
                                                                                                                                    <link rel="stylesheet" href="' . asset('assets/css/module-css/why-choose.css') . '"/>
                                                                                                                                    <link rel="stylesheet" href="' . asset('assets/css/module-css/appiontment.css') . '"/>
                                                                                                                                    <link rel="stylesheet" href="' . asset('assets/css/module-css/video.css') . '"/>
                                                                                                                                    <link rel="stylesheet" href="' . asset('assets/css/module-css/before-and-after.css') . '"/>
                                                                                                                                    <link rel="stylesheet" href="' . asset('assets/css/module-css/counter.css') . '"/>
                                                                                                                                    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@21.0.8/build/css/intlTelInput.css"/>';

@endphp
@section('content')
    <style>
        .icon-arrow-left:before {
            content: "\e929" !important;
        }

        .image_c {
            height: 280px;
            object-fit: cover;
            width: 100%;
        }

        .banner-two__img {
            position: relative;
            height: 650px;
            width: 100%;
            border-radius: 20px;
            overflow: hidden;
            background-color: #f8f8f8;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .banner-two__img img {
            width: 100%;
            height: 100%;
            /* object-fit: cover; All images will fill the fixed box perfectly */
            object-position: center;
        }

        /* Banner Carousel Dots & Arrows */
        .banner-two__carousel.owl-carousel {
            padding-bottom: 50px; /* Space for dots below */
        }

        .banner-two__carousel.owl-carousel .owl-nav {
            position: absolute;
            top: 50%;
            width: calc(100% + 40px);
            left: -20px;
            display: flex;
            justify-content: space-between;
            transform: translateY(-50%);
            pointer-events: none;
            z-index: 10;
        }

        .banner-two__carousel.owl-carousel .owl-nav button.owl-prev,
        .banner-two__carousel.owl-carousel .owl-nav button.owl-next {
            width: 44px;
            height: 44px;
            background-color: #ffffff !important;
            color: #00bdd6 !important;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            pointer-events: all;
            opacity: 0.9;
        }

        .banner-two__carousel.owl-carousel .owl-nav button.owl-prev:hover,
        .banner-two__carousel.owl-carousel .owl-nav button.owl-next:hover {
            background-color: #00bdd6 !important;
            color: #ffffff !important;
            opacity: 1;
            transform: scale(1.1);
        }

        .banner-two__carousel.owl-carousel .owl-dots {
            position: absolute;
            bottom: 0px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 12px;
            z-index: 10;
        }

        .banner-two__carousel.owl-carousel .owl-dots .owl-dot span {
            width: 10px;
            height: 10px;
            background-color: #d1d9e6 !important;
            border-radius: 50%;
            transition: all 0.3s ease;
            display: block;
            margin: 0 !important;
        }

        .banner-two__carousel.owl-carousel .owl-dots .owl-dot.active span {
            background-color: #00bdd6 !important;
            width: 25px;
            border-radius: 5px;
        }

        .form-submit-spinner {
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.35);
            border-top-color: #fff;
            border-radius: 50%;
            display: inline-block;
            vertical-align: middle;
            margin-right: 8px;
            animation: formSpin 0.8s linear infinite;
        }

        @keyframes formSpin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Brand Logos Styling */
        .brand-two__img {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100px;
            width: 100%;
            padding: 0 15px;
        }
        .brand-two__img img {
            max-width: 150px;
            max-height: 80px;
            width: auto;
            height: auto;
            object-fit: contain;
            transition: all 0.4s ease-in-out;
            /* filter: grayscale(100%); */
            /* opacity: 0.6; */
        }
        .brand-two__img:hover img {
            transform: scale(1.1) translateY(-5px);
            filter: grayscale(0%);
            opacity: 1;
        }
        .brand-two__single {
            padding: 20px;
            background: #fff;
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        .brand-two__single:hover {
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        /* intl-tel-input custom styles */
        .iti {
            width: 100%;
            display: block;
        }

        .iti__selected-dial-code {
            font-size: 14px;
            color: var(--careon-gray);
        }

        .iti--separate-dial-code .iti__selected-flag {
            background: transparent !important;
            padding-left: 0;
        }

        .contact-two__input-box .iti input[type="tel"] {
            height: 60px;
            width: 100%;
            padding-left: 55px !important;
            padding-right: 30px;
            outline: none;
            font-size: 14px;
            font-weight: 400;
            background-color: transparent;
            border: 1px solid var(--careon-bdr-color);
            color: var(--careon-gray);
            display: block;
            border-radius: var(--careon-bdr-radius);
            transition: all 500ms ease;
        }

        .contact-two__input-box .iti input[type="tel"]:focus {
            border-color: var(--careon-base);
        }

        /* FAQ Contact Info Fix */
        .faq-three__contact-info {
            max-width: 350px !important;
            width: auto !important;
        }

        .faq-three__contact-info-number p {
            font-size: 16px !important;
            line-height: 1.4 !important;
        }

        .faq-three__contact-info-number p a {
            word-break: break-all;
        }

        @media (max-width: 480px) {
            .faq-three__contact-info {
                max-width: 280px !important;
            }
            .faq-three__contact-info-number p {
                font-size: 14px !important;
            }
        }

        .out-of-stock-badge-home {
            position: absolute;
            top: 15px;
            left: 15px;
            background: rgba(255, 77, 79, 0.9);
            color: #fff;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            z-index: 5;
            backdrop-filter: blur(4px);
            letter-spacing: 0.5px;
            box-shadow: 0 4px 10px rgba(255, 77, 79, 0.3);
        }
    </style>
    <x-strickyHeaderThree />


    <!--Banner Two Start -->
    <section class="banner-two">
        <div class="banner-two__shape-bg" style="background-image: url(assets/images/shapes/banner-two-shape-bg.png);">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-xl-6">
                    <div class="banner-two__left sec-title-animation animation-style2">
                       
                        <h1 class="banner-two__title title-animation">Better Home Care <span>Starts With the Right
                                Products</span> </h1>
                        <p class="banner-two__text">Find mobility aids, incontinence supplies, home safety equipment,
                            compression, braces, and daily living essentials — with expert guidance from real people you can
                            call or visit today. </p>
                        <div class="banner-two__btn-box">
                            <a href="{{ route('collections') }}" class="thm-btn">Shop our Products<span
                                    class="icon-arrow-right"></span> </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="banner-two__right wow slideInRight" data-wow-delay="100ms" data-wow-duration="2500ms" style="padding-top:20px
                                                                                        ">
                        <div class="banner-two__carousel owl-theme owl-carousel">
                            @forelse($carousels as $carousel)
                                <div class="item">
                                    <div class="banner-two__img" style="background-image: url('{{ asset($carousel->image_url) }}');">
                                        <img src="{{ asset($carousel->image_url) }}" alt="{{ mb_strlen(trim($carousel->title ?? '')) >= 10 ? $carousel->title : 'Courtice Home Health Care - medical equipment rentals and mobility store' }}" width="650" height="650">
                                    </div>
                                </div>
                            @empty
                                <div class="item">
                                    <div class="banner-two__img" style="background-image: url('{{ asset("/assets/images/home.png") }}');">
                                        <img src="{{ asset("/assets/images/home.png") }}" alt="" width="650" height="650">
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="banner-two__img" style="background-image: url('{{ asset("/assets/images/resources/main-slider-img-1.jpg") }}');">
                                        <img src="{{ asset("/assets/images/resources/main-slider-img-1.jpg") }}" alt="" width="650" height="650">
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="banner-two__img" style="background-image: url('{{ asset("/assets/images/resources/main-slider-img-2.jpg") }}');">
                                        <img src="{{ asset("/assets/images/resources/main-slider-img-2.jpg") }}" alt="" width="650" height="650">
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Enhanced Counter Box (Full Width) -->
            <style>
                .hc-counter-box {
                    margin-top: 50px;
                    width: 100%;
                }

                .hc-counter-list {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 0;
                    padding: 0;
                    margin: 0;
                    list-style: none;
                    background: linear-gradient(135deg, rgba(0, 189, 214, 0.08) 0%, rgba(0, 120, 160, 0.12) 100%);
                    border-radius: 20px;
                    border: 1px solid rgba(0, 189, 214, 0.18);
                    backdrop-filter: blur(8px);
                    overflow: hidden;
                    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
                }

                .hc-counter-list>li {
                    flex: 1 1 25%;
                    position: relative;
                    border-right: 1px solid rgba(0, 189, 214, 0.15);
                }

                .hc-counter-list>li:last-child {
                    border-right: none;
                }

                .hc-counter-item {
                    display: flex;
                    align-items: center;
                    gap: 16px;
                    padding: 30px 25px;
                    transition: all 0.3s ease;
                    cursor: default;
                    height: 100%;
                }

                .hc-counter-item:hover {
                    background: rgba(0, 189, 214, 0.06);
                }

                .hc-counter-icon-wrap {
                    flex-shrink: 0;
                    width: 54px;
                    height: 54px;
                    border-radius: 14px;
                    background: linear-gradient(135deg, #00bdd680, #fff);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    box-shadow: 0 4px 14px rgba(0, 189, 214, 0.25);
                    transition: all 0.3s ease;
                }

                .hc-counter-item:hover .hc-counter-icon-wrap {
                    transform: translateY(-3px) scale(1.05);
                    box-shadow: 0 8px 20px rgba(0, 189, 214, 0.35);
                }

                .hc-counter-icon-wrap img {
                    max-width: 28px;
                    max-height: 28px;
                    object-fit: contain;
                }

                .hc-counter-body {
                    display: flex;
                    flex-direction: column;
                    min-width: 0;
                }

                .hc-counter-label {
                    margin: 0;
                    font-size: 14px;
                    font-weight: 600;
                    color: #0d1e3b;
                    line-height: 1.3;
                }

                /* Responsive Adjustments */
                @media (max-width: 1199px) {
                    .hc-counter-list>li {
                        flex: 1 1 50%;
                    }
                    .hc-counter-list>li:nth-child(2n) {
                        border-right: none;
                    }
                    .hc-counter-list>li:nth-child(1), 
                    .hc-counter-list>li:nth-child(2) {
                        border-bottom: 1px solid rgba(0, 189, 214, 0.15);
                    }
                }

                @media (max-width: 767px) {
                    .hc-counter-list>li {
                        flex: 1 1 100%;
                        border-right: none;
                        border-bottom: 1px solid rgba(0, 189, 214, 0.15);
                    }
                    .hc-counter-list>li:last-child {
                        border-bottom: none;
                    }
                    .hc-counter-item {
                        padding: 20px;
                    }
                }

                /* About Us section - redesign */
                .about-four__img-box {
                    position: relative;
                    border-radius: 20px;
                    overflow: hidden;
                    box-shadow: 0 18px 40px rgba(13, 33, 55, 0.12);
                }
                .about-four__carousel.owl-carousel .owl-stage-outer {
                    overflow: hidden;
                    border-radius: 20px;
                }
                .about-four__carousel .about-four__img {
                    padding-top: 0 !important;
                    aspect-ratio: 5 / 6;
                    overflow: hidden;
                    border-radius: 0 !important;
                }
                .about-four__carousel .about-four__img img {
                    width: 100% !important;
                    height: 100% !important;
                    object-fit: cover;
                    display: block;
                }
                @media (max-width: 767px) {
                    .about-four__carousel .about-four__img { aspect-ratio: 4 / 3; }
                }
                .abt-badge {
                    position: absolute;
                    left: 20px;
                    bottom: 56px;
                    z-index: 11;
                    background: #D4581A;
                    color: #fff;
                    border-radius: 14px;
                    padding: 12px 18px;
                    line-height: 1.15;
                    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.22);
                }
                .abt-badge strong { display: block; font-size: 26px; font-weight: 800; }
                .abt-badge span { font-size: 13px; font-weight: 600; opacity: 0.95; }

                .about-four__carousel.owl-carousel .owl-nav {
                    position: absolute;
                    top: 50%;
                    width: 100%;
                    transform: translateY(-50%);
                    display: flex;
                    justify-content: space-between;
                    padding: 0 16px;
                    pointer-events: none;
                    z-index: 10;
                }
                .about-four__carousel.owl-carousel .owl-nav button {
                    width: 46px;
                    height: 46px;
                    background-color: #fff !important;
                    color: #0D2137 !important;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 16px;
                    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
                    pointer-events: all;
                    transition: all 0.3s ease;
                }
                .about-four__carousel.owl-carousel .owl-nav button:hover {
                    background-color: #D4581A !important;
                    color: #fff !important;
                    transform: scale(1.08);
                }
                .about-four__carousel.owl-carousel .owl-dots {
                    position: absolute;
                    bottom: 16px;
                    left: 50%;
                    transform: translateX(-50%);
                    display: flex;
                    gap: 10px;
                    z-index: 10;
                }
                .about-four__carousel.owl-carousel .owl-dots .owl-dot span {
                    width: 10px;
                    height: 10px;
                    background: rgba(255, 255, 255, 0.55) !important;
                    border-radius: 50%;
                    display: block;
                    margin: 0 !important;
                    transition: all 0.3s ease;
                }
                .about-four__carousel.owl-carousel .owl-dots .owl-dot.active span {
                    background: #fff !important;
                    width: 26px;
                    border-radius: 6px;
                }

                .abt-right .section-title__title {
                    font-size: clamp(28px, 3.1vw, 42px) !important;
                    line-height: 1.2 !important;
                    margin-bottom: 0;
                }
                .abt-right .about-four__text {
                    margin: 0 0 16px;
                    line-height: 1.75;
                }
                .abt-points {
                    list-style: none;
                    padding: 0;
                    margin: 26px 0 28px;
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 14px 24px;
                }
                .abt-points li {
                    display: flex;
                    align-items: center;
                    gap: 12px;
                    font-weight: 600;
                    color: #0D2137;
                    font-size: 15px;
                }
                .abt-points li i {
                    flex: 0 0 28px;
                    width: 28px;
                    height: 28px;
                    border-radius: 50%;
                    background: rgba(212, 88, 26, 0.12);
                    color: #D4581A;
                    font-size: 12px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }
                @media (max-width: 575px) {
                    .abt-points { grid-template-columns: 1fr; }
                }
                .abt-stat {
                    display: flex;
                    align-items: center;
                    gap: 18px;
                    padding: 18px 22px;
                    margin-bottom: 30px;
                    background: #fff;
                    border: 1px solid #eceff3;
                    border-left: 5px solid #D4581A;
                    border-radius: 14px;
                    box-shadow: 0 10px 28px rgba(13, 33, 55, 0.06);
                }
                .abt-stat__num {
                    font-size: 44px;
                    font-weight: 800;
                    line-height: 1;
                    color: #0D2137;
                }
                .abt-stat__num .odometer { font-size: inherit; line-height: 1; }
                .abt-stat__text small {
                    display: block;
                    font-size: 13px;
                    color: #6b7785;
                }
                .abt-stat__text b {
                    font-size: 18px;
                    color: #0D2137;
                }

                /* Keep Featured dots consistent */
                .featured-products__carousel.owl-carousel .owl-dots,
                .featured-services__carousel.owl-carousel .owl-dots {
                    display: flex;
                    justify-content: center;
                    gap: 8px;
                    margin-top: 30px;
                }

                .featured-products__carousel.owl-carousel .owl-dots .owl-dot span,
                .featured-services__carousel.owl-carousel .owl-dots .owl-dot span {
                    width: 10px;
                    height: 10px;
                    background: #d1d9e6;
                    border-radius: 50%;
                    display: block;
                    transition: all 0.3s ease;
                }

                .featured-products__carousel.owl-carousel .owl-dots .owl-dot.active span,
                .featured-services__carousel.owl-carousel .owl-dots .owl-dot.active span {
                    background: #00bdd6;
                    width: 25px;
                    border-radius: 5px;
                }
            </style>

            <div class="hc-counter-box">
                <ul class="hc-counter-list">
                    <!-- Card 1: ADP Authorized Vendor -->
                    <li>
                        <div class="hc-counter-item">
                            <div class="hc-counter-icon-wrap">
                                <img src="{{ asset('assets/images/ontario-logo--desktop.png') }}" alt="ADP Authorized">
                            </div>
                            <div class="hc-counter-body">
                                <p class="hc-counter-label">Assistive Devices Program Authorized Vendor</p>
                            </div>
                        </div>
                    </li>
                    <!-- Card 2: Direct Billing Green Shield -->
                    <li>
                        <div class="hc-counter-item">
                            <div class="hc-counter-icon-wrap">
                                <img src="{{ asset('assets/images/greenshield.png') }}" alt="Direct Billing">
                            </div>
                            <div class="hc-counter-body">
                                <p class="hc-counter-label">Direct Billing: Green Shield Canada</p>
                            </div>
                        </div>
                    </li>
                    <!-- Card 3: WSIB & Veterans -->
                    <li>
                        <div class="hc-counter-item">
                            <div class="hc-counter-icon-wrap">
                                <img src="{{ asset('assets/images/wsib_favicon.png') }}" alt="WSIB & Veterans">
                            </div>
                            <div class="hc-counter-body">
                                <p class="hc-counter-label">WSIB &amp; Veterans Affairs Support</p>
                            </div>
                        </div>
                    </li>
                    <!-- Card 4: Local Store Same-Day -->
                    <li>
                        <div class="hc-counter-item">
                            <div class="hc-counter-icon-wrap">
                                <img src="{{ asset('assets/images/canada.png') }}" alt="Local Store">
                            </div>
                            <div class="hc-counter-body">
                                <p class="hc-counter-label">Local Store — Same-Day Availability</p>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </section>
    <!--Banner Two End -->

    <!--Sliding Text Start-->
    <section class="sliding-text">
        <div class="sliding-text__inner">
            <ul class="sliding-text__list marquee_mode-1 list-unstyled">
                @forelse ($slidingTexts as $item)
                    <li>
                        <p>{{ $item->text }}</p>
                    </li>
                @empty
                    <li>
                        <p>Get 20% off your first healthcare service.</p>
                    </li>
                    <li>
                        <p>Take advantage of a 20% discount on your first treatment.</p>
                    </li>
                    <li>
                        <p>Unlock a 20% savings on your first medical service.</p>
                    </li>
                    <li>
                        <p>Enjoy a 20% reduction on your first healthcare appointment.</p>
                    </li>
                    <li>
                        <p>Receive a 20% discount on your first visit to our medical facility.</p>
                    </li>
                @endforelse
            </ul>
        </div>
    </section>
    <!--Sliding Text End-->

    <!--new service added -->

    <!--Blog Five Start -->
    <section class="blog-five">
        <div class="container">
            <div class="section-title-three text-center sec-title-animation animation-style2">
                <!--<h6 class="section-title-three__tagline">Our Blog and news</h6>-->
                <h3 class="section-title-three__title title-animation">Explore Featured Products.

                </h3>
            </div>
            <div class="featured-products__carousel owl-theme owl-carousel">
                @foreach ($featuredProductServices as $service)
                    @php
                        $plainText = trim(strip_tags($service->ServicesText ?? ''));
                        $showText = $plainText !== '' && strcasecmp($plainText, trim($service->ServicesTitle)) !== 0;
                    @endphp
                    <div class="item">
                        <a class="fp-card" href="{{ route('coming-soon') }}">
                            <span class="fp-card__imgwrap">
                                <img src="{{ !empty($service->serviceimage) ? asset('uploads/services/' . $service->serviceimage) : asset('/assets/images/own/wheelchair.jpg') }}"
                                    alt="{{ $service->ServicesTitle }}" loading="lazy">
                            </span>
                            <span class="fp-card__body">
                                <span class="fp-card__title">{{ $service->ServicesTitle }}</span>
                                @if($showText)
                                    <span class="fp-card__text">{{ Str::limit($plainText, 90) }}</span>
                                @endif
                                <span class="fp-card__btn">Shop Now <i class="fa fa-arrow-right"></i></span>
                            </span>
                        </a>
                    </div>
                @endforeach
            </div>
            <style>
                .featured-products__carousel .owl-stage { display: flex; margin: 0 auto; }
                .featured-products__carousel .owl-item { display: flex; }
                .featured-products__carousel .item { width: 100%; display: flex; padding: 6px 4px 22px; }
                .fp-card { display: flex; flex-direction: column; width: 100%; background: #fff; border: 1px solid #eceff3; border-radius: 20px; overflow: hidden; text-decoration: none; box-shadow: 0 10px 28px rgba(13, 33, 55, 0.07); transition: transform .35s ease, box-shadow .35s ease; }
                .fp-card:hover { transform: translateY(-6px); box-shadow: 0 18px 40px rgba(13, 33, 55, 0.15); }
                .fp-card__imgwrap { display: block; aspect-ratio: 4 / 3; overflow: hidden; background: #f3f5f8; }
                .fp-card__imgwrap img { width: 100% !important; height: 100% !important; object-fit: cover; display: block; transition: transform .6s ease; }
                .fp-card:hover .fp-card__imgwrap img { transform: scale(1.06); }
                .fp-card__body { display: flex; flex-direction: column; flex: 1; padding: 22px 24px 24px; gap: 10px; }
                .fp-card__title { color: #0D2137; font-size: 21px; font-weight: 700; line-height: 1.25; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.5em; }
                .fp-card__text { color: #667085; font-size: 15px; line-height: 1.6; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
                .fp-card__btn { margin-top: auto; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 13px 20px; border-radius: 10px; background: #0D2137; color: #fff; font-weight: 700; font-size: 14px; transition: background .3s ease; }
                .fp-card:hover .fp-card__btn { background: #D4581A; }
            </style>

            <!--<div class="row">-->
            <!--Blog Five Single Start-->
            <!--    <div class="col-xl-4 col-lg-4 wow fadeInLeft" data-wow-delay="100ms">-->
            <!--        <div class="blog-five__single">-->
            <!--            <div class="blog-five__img-box">-->
            <!--                <div class="blog-five__img">-->
            <!--                    <img src="{{ asset("/assets/images/blog/blog-5-1.jpg") }}" alt="">-->
            <!--                    <div class="blog-five__plus">-->
            <!--                        <a href="{{ url("blog-details") }}"><i class="fa fa-plus"></i></a>-->
            <!--                    </div>-->
            <!--                </div>-->
            <!--            </div>-->
            <!--            <div class="blog-five__content">-->
            <!--                <ul class="blog-five__meta list-unstyled">-->
            <!--                    <li>-->
            <!--                        <div class="icon">-->
            <!--                            <span class="icon-user"></span>-->
            <!--                        </div>-->
            <!--                        <p>By admin</p>-->
            <!--                    </li>-->
            <!--                    <li>-->
            <!--                        <div class="icon">-->
            <!--                            <span class="icon-calender"></span>-->
            <!--                        </div>-->
            <!--                        <p>20, june 2024</p>-->
            <!--                    </li>-->
            <!--                </ul>-->
            <!--                <h3 class="blog-five__title"><a href="{{ url("blog-details") }}">Fresh Breath Dental Spa</a>-->
            <!--                </h3>-->
            <!--                <p class="blog-five__text">Dental care is essential for maintaining health and overall-->
            <!--                    well-being Regular </p>-->
            <!--                <div class="blog-five__read-more">-->
            <!--                    <a href="{{ url("blog-details") }}">Read More <span class="icon-arrow-right"></span>-->
            <!--                    </a>-->
            <!--                </div>-->
            <!--            </div>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--Blog Five Single End-->
            <!--Blog Five Single Start-->
            <!--    <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="200ms">-->
            <!--        <div class="blog-five__single">-->
            <!--            <div class="blog-five__img-box">-->
            <!--                <div class="blog-five__img">-->
            <!--                    <img src="{{ asset("/assets/images/blog/blog-5-2.jpg") }}" alt="">-->
            <!--                    <div class="blog-five__plus">-->
            <!--                        <a href="{{ url("blog-details") }}"><i class="fa fa-plus"></i></a>-->
            <!--                    </div>-->
            <!--                </div>-->
            <!--            </div>-->
            <!--            <div class="blog-five__content">-->
            <!--                <ul class="blog-five__meta list-unstyled">-->
            <!--                    <li>-->
            <!--                        <div class="icon">-->
            <!--                            <span class="icon-user"></span>-->
            <!--                        </div>-->
            <!--                        <p>By admin</p>-->
            <!--                    </li>-->
            <!--                    <li>-->
            <!--                        <div class="icon">-->
            <!--                            <span class="icon-calender"></span>-->
            <!--                        </div>-->
            <!--                        <p>20, june 2024</p>-->
            <!--                    </li>-->
            <!--                </ul>-->
            <!--                <h3 class="blog-five__title"><a href="{{ url("blog-details") }}">Gentle Touch Dental Care</a>-->
            <!--                </h3>-->
            <!--                <p class="blog-five__text">Dental care is essential for maintaining health and overall-->
            <!--                    well-being Regular </p>-->
            <!--                <div class="blog-five__read-more">-->
            <!--                    <a href="{{ url("blog-details") }}">Read More <span class="icon-arrow-right"></span>-->
            <!--                    </a>-->
            <!--                </div>-->
            <!--            </div>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--Blog Five Single End-->
            <!--Blog Five Single Start-->
            <!--    <div class="col-xl-4 col-lg-4 wow fadeInRight" data-wow-delay="300ms">-->
            <!--        <div class="blog-five__single">-->
            <!--            <div class="blog-five__img-box">-->
            <!--                <div class="blog-five__img">-->
            <!--                    <img src="{{ asset("/assets/images/blog/blog-5-3.jpg") }}" alt="">-->
            <!--                    <div class="blog-five__plus">-->
            <!--                        <a href="{{ url("blog-details") }}"><i class="fa fa-plus"></i></a>-->
            <!--                    </div>-->
            <!--                </div>-->
            <!--            </div>-->
            <!--            <div class="blog-five__content">-->
            <!--                <ul class="blog-five__meta list-unstyled">-->
            <!--                    <li>-->
            <!--                        <div class="icon">-->
            <!--                            <span class="icon-user"></span>-->
            <!--                        </div>-->
            <!--                        <p>By admin</p>-->
            <!--                    </li>-->
            <!--                    <li>-->
            <!--                        <div class="icon">-->
            <!--                            <span class="icon-calender"></span>-->
            <!--                        </div>-->
            <!--                        <p>20, june 2024</p>-->
            <!--                    </li>-->
            <!--                </ul>-->
            <!--                <h3 class="blog-five__title"><a href="{{ url("blog-details") }}">White Pearl Dentistry teeth</a>-->
            <!--                </h3>-->
            <!--                <p class="blog-five__text">Dental care is essential for maintaining health and overall-->
            <!--                    well-being Regular </p>-->
            <!--                <div class="blog-five__read-more">-->
            <!--                    <a href="{{ url("blog-details") }}">Read More <span class="icon-arrow-right"></span>-->
            <!--                    </a>-->
            <!--                </div>-->
            <!--            </div>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--Blog Five Single End-->
            <!--</div>-->
        </div>
    </section>
    <!--Blog Five End -->


    <!--Services Four Start -->
    <!--<section class="services-four">-->
    <!--    <div class="container">-->
    <!--        <div class="section-title text-center sec-title-animation animation-style1">-->
    <!--            <h6 class="section-title__tagline">Our Services</h6>-->
    <!--            <h3 class="section-title__title title-animation">Health Products-->
    <!--            </h3>-->
    <!--        </div>-->
    <!--        <div class="row">-->
    <!--Services Four Single Start -->
    <!--            <div class="col-xl-4 col-lg-4 wow fadeInLeft" data-wow-delay="100ms">-->
    <!--                <div class="services-four__single">-->
    <!--                    <div class="services-four__icon">-->
    <!--                        <span class="icon-teeth"></span>-->
    <!--                    </div>-->
    <!--                    <h3 class="services-four__title"><a href="{{ url("vitality-health-solutions") }}">Oral Cancer</a>-->
    <!--                    </h3>-->
    <!--                    <p class="services-four__text">Dental care is essential for maintaining oral health and-->
    <!--                        overall well-being</p>-->
    <!--                    <div class="services-four__btn-box">-->
    <!--                        <a href="{{ url("vitality-health-solutions") }}" class="thm-btn">Read More <span-->
    <!--                                class="icon-arrow-right"></span>-->
    <!--                        </a>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--Services Four Single End -->
    <!--Services Four Single Start -->
    <!--            <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="200ms">-->
    <!--                <div class="services-four__single">-->
    <!--                    <div class="services-four__icon">-->
    <!--                        <span class="icon-teeth-4"></span>-->
    <!--                    </div>-->
    <!--                    <h3 class="services-four__title"><a href="{{ url("wellSpring-wellness-center") }}">Dental-->
    <!--                            Implants</a></h3>-->
    <!--                    <p class="services-four__text">Dental care is essential for maintaining oral health and-->
    <!--                        overall well-being</p>-->
    <!--                    <div class="services-four__btn-box">-->
    <!--                        <a href="{{ url("wellSpring-wellness-center") }}" class="thm-btn">Read More <span-->
    <!--                                class="icon-arrow-right"></span>-->
    <!--                        </a>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--Services Four Single End -->
    <!--Services Four Single Start -->
    <!--            <div class="col-xl-4 col-lg-4 wow fadeInRight" data-wow-delay="300ms">-->
    <!--                <div class="services-four__single">-->
    <!--                    <div class="services-four__icon">-->
    <!--                        <span class="icon-teeth-5"></span>-->
    <!--                    </div>-->
    <!--                    <h3 class="services-four__title"><a href="{{ url("evergreen-medical-center") }}">Orthodontics</a>-->
    <!--                    </h3>-->
    <!--                    <p class="services-four__text">Dental care is essential for maintaining oral health and-->
    <!--                        overall well-being</p>-->
    <!--                    <div class="services-four__btn-box">-->
    <!--                        <a href="{{ url("evergreen-medical-center") }}" class="thm-btn">Read More <span-->
    <!--                                class="icon-arrow-right"></span>-->
    <!--                        </a>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--Services Four Single End -->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->
    <!--Services Four End -->

    <!--About Four Start -->
    <section class="about-four">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-6">
                    <div class="about-four__left wow slideInLeft" data-wow-delay="100ms" data-wow-duration="2500ms">
                        <div class="about-four__img-box">
                            <div class="about-four__carousel owl-theme owl-carousel">
                                @forelse($aboutCarousels as $carousel)
                                    <div class="item">
                                        <div class="about-four__img">
                                            <img src="{{ asset($carousel->image_url) }}" alt="{{ mb_strlen(trim($carousel->title ?? '')) >= 10 ? $carousel->title : 'Courtice Home Health Care - medical equipment rentals and mobility store' }}">
                                        </div>
                                    </div>
                                @empty
                                    <div class="item">
                                        <div class="about-four__img">
                                            <img src="{{ asset("/assets/images/main.png") }}" alt="Courtice Home Health Care Storefront">
                                        </div>
                                    </div>
                                    <div class="item">
                                        <div class="about-four__img">
                                            <img src="{{ asset("/assets/images/aboutus_1.png") }}" alt="Our Services">
                                        </div>
                                    </div>
                                    <div class="item">
                                        <div class="about-four__img">
                                            <img src="{{ asset("/assets/images/aboutus_2.png") }}" alt="Our Team">
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                            <div class="abt-badge">
                                <strong>15+ Years</strong>
                                <span>serving Courtice</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="about-four__right abt-right">
                        <div class="section-title text-left sec-title-animation animation-style2">
                            <h6 class="section-title__tagline">About us</h6>
                            <h3 class="section-title__title title-animation">At Courtice Home Health Care, we&rsquo;ve proudly
                                supported independent living in our community for 15+ years.
                            </h3>
                        </div>

                        <p class="about-four__text">
                            Our knowledgeable team works closely with you to understand your needs and recommend the right
                            products &mdash; from mobility and accessibility solutions to essential daily-living supports.
                        </p>

                        <p class="about-four__text">
                            More than a store, we are your local care partner. Rooted in the community, we are committed to
                            helping individuals and families live safely, comfortably, and with confidence at home.
                        </p>

                        <ul class="abt-points">
                            <li><i class="fa fa-check"></i> Mobility &amp; Accessibility Solutions</li>
                            <li><i class="fa fa-check"></i> Daily Living Aids &amp; Supports</li>
                            <li><i class="fa fa-check"></i> Home Safety Equipment</li>
                            <li><i class="fa fa-check"></i> Personalized Product Guidance</li>
                        </ul>

                        <div class="abt-stat">
                            <div class="abt-stat__num"><span class="odometer" data-count="500">00</span>+</div>
                            <div class="abt-stat__text">
                                <small>Trusted by over</small>
                                <b>Communities Served</b>
                            </div>
                        </div>

                        <div class="about-four__btn-and-call-box">
                            <div class="about-four__btn-box">
                                <a href="{{ url("about") }}" class="thm-btn">More About Us <span
                                        class="icon-arrow-right"></span> </a>
                            </div>
                            <div class="about-four__call">
                                <div class="about-four__call-icon">
                                    <span class="icon-call"></span>
                                </div>
                                <div class="about-four__call-number">
                                    <p>Need help?</p>
                                    <h5><a href="{{ url("tel:+19057210004") }}">(905)-721-0004</a></h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--About Four End -->

    <!--Team Four Start -->
    <section class="team-four">
        <div class="container">
            <div class="section-title text-center sec-title-animation animation-style1">
                <h3 class="section-title__title title-animation"> Our Services
                </h3>
            </div>
            <div class="featured-services__carousel owl-theme owl-carousel">
                @foreach ($featuredServices as $index => $service)
                    @php
                        $detailSlug = !empty($service->servicesUrl)
                            ? $service->servicesUrl
                            : \Illuminate\Support\Str::slug($service->ServicesTitle);
                        $detailUrl = route('services.details', $detailSlug);
                    @endphp
                    <div class="svc-item">
                        <a class="svc-card" href="{{ $detailUrl }}" aria-label="{{ $service->ServicesTitle }}">
                            <img class="svc-card__img"
                                src="{{ !empty($service->serviceimage) ? asset('uploads/services/' . $service->serviceimage) : asset('/assets/images/own/wheelchair.jpg') }}"
                                alt="{{ $service->ServicesTitle }}" loading="lazy">
                            <span class="svc-card__shade"></span>
                            <span class="svc-card__bar">
                                <span class="svc-card__title">{{ $service->ServicesTitle }}</span>
                                <span class="svc-card__arrow"><i class="fa fa-arrow-right"></i></span>
                            </span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <style>
        .svc-card { position: relative; display: block; aspect-ratio: 4 / 5; border-radius: 20px; overflow: hidden; background: #e9edf2; box-shadow: 0 12px 30px rgba(13, 33, 55, 0.10); text-decoration: none; transition: transform .35s ease, box-shadow .35s ease; }
        .svc-card:hover { transform: translateY(-6px); box-shadow: 0 18px 40px rgba(13, 33, 55, 0.18); }
        .svc-card__img { position: absolute; inset: 0; width: 100% !important; height: 100% !important; object-fit: cover; transition: transform .6s ease; }
        .svc-card:hover .svc-card__img { transform: scale(1.06); }
        .svc-card__shade { position: absolute; inset: 0; background: linear-gradient(to top, rgba(6, 23, 56, 0.88) 0%, rgba(6, 23, 56, 0.35) 38%, rgba(6, 23, 56, 0) 62%); }
        .svc-card__bar { position: absolute; left: 0; right: 0; bottom: 0; display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 22px 22px 24px; }
        .svc-card__title { color: #fff; font-size: 21px; font-weight: 700; line-height: 1.25; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .svc-card__arrow { flex: 0 0 44px; width: 44px; height: 44px; border-radius: 50%; background: #fff; color: #0D2137; display: flex; align-items: center; justify-content: center; font-size: 15px; transition: background .3s ease, color .3s ease, transform .3s ease; }
        .svc-card:hover .svc-card__arrow { background: #D4581A; color: #fff; transform: translateX(3px); }
    </style>
    <!--Team Four End -->

    <!--Counter Three Start -->
    <!--Counter Three Start -->
    <section class="counter-three">
        <div class="container">
            <div class="counter-three__inner">
                <style>
                    .counter-three__count-box {
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        gap: 5px;
                    }
                    .counter-three__count-box h3.odometer {
                        line-height: 1.2 !important;
                        display: flex;
                        align-items: center;
                        color: var(--careon-black);
                    }
                    .odometer.odometer-auto-theme .odometer-digit, 
                    .odometer.odometer-theme-default .odometer-digit {
                        overflow: visible !important;
                        background: transparent !important;
                        margin: 0 2px !important;
                    }
                    .odometer.odometer-auto-theme .odometer-digit .odometer-digit-inner, 
                    .odometer.odometer-theme-default .odometer-digit .odometer-digit-inner {
                        left: auto !important;
                    }
                    .odometer-digit-inner, .odometer-ribbon, .odometer-value {
                        background: transparent !important;
                    }
                </style>
                <ul class="list-unstyled counter-three__list">
                    <li>
                        <div class="counter-three__single">
                            <div class="counter-three__count-box">
                                <h3 class="odometer" data-count="1500">00</h3>
                                <span>+</span>
                            </div>
                            <p class="counter-three__text"> Products Available</p>
                        </div>
                    </li>
                    <li>
                        <div class="counter-three__single">
                            <div class="counter-three__count-box">
                                <h3 class="odometer" data-count="4000">00</h3>
                                <span>+</span>
                            </div>
                            <p class="counter-three__text">Customers Served</p>
                        </div>
                    </li>
                    <li>
                        <div class="counter-three__single">
                            <div class="counter-three__count-box">
                                <h3 class="odometer" data-count="15">00</h3>
                                <span>+</span>
                            </div>
                            <p class="counter-three__text"> Mobility & Home Care Categories
                            </p>
                        </div>
                    </li>
                    <li>
                        <div class="counter-three__single">
                            <div class="counter-three__count-box">
                                <h3 class="odometer" data-count="100">00</h3>
                                <span>%</span>
                            </div>
                            <p class="counter-three__text">Local
                                Courtice, Ontario Store
                            </p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </section>
    <!--Counter Three End -->

    <!--Counter Three End -->

    <!--Faq Three Start -->
    <section class="faq-three">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-6">
                    <div class="faq-three__left">
                        <div class="section-title text-left sec-title-animation animation-style2">
                            <h6 class="section-title__tagline">Ask Questions</h6>
                            <h3 class="section-title__title title-animation">Frequently Asked <br> Questions
                            </h3>
                        </div>
                        <div class="accrodion-grp faq-one-accrodion" data-grp-name="faq-one-accrodion-1">
                            @forelse ($homeFaqs as $index => $faq)
                                @php
                                    $isLeft = $index % 2 === 0;
                                    $animationClass = $isLeft ? 'fadeInLeft' : 'fadeInRight';
                                    $animationDelay = (($index + 1) * 100) . 'ms';
                                @endphp
                                <div class="accrodion wow {{ $animationClass }}"
                                    data-wow-delay="{{ $animationDelay }}">
                                    <div class="accrodion-title">
                                        <div class="faq-three-accrodion__count"></div>
                                        <h4>{{ $faq->question }}</h4>
                                    </div>
                                    <div class="accrodion-content">
                                        <div class="inner">
                                            {!! $faq->answer !!}
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="accrodion wow fadeInLeft" data-wow-delay="100ms">
                                    <div class="accrodion-title">
                                        <div class="faq-three-accrodion__count"></div>
                                        <h4>No FAQs available right now.</h4>
                                    </div>
                                </div>
                            @endforelse
                        </div>

                    </div>
                </div>
                <div class="col-xl-6 col-lg-6">
                    <div class="faq-three__right wow slideInRight" data-wow-delay="100ms" data-wow-duration="2500ms">
                        <div class="faq-three__img">
                            <img src="{{ asset("/assets/images/faq.png") }}" alt="" style="height:750px">
                            <div class="faq-three__contact-info">
                                <ul class="list-unstyled faq-three__contact-info-list">
                                    <li>
                                        <div class="faq-three__contact-info-icon-box">
                                            <div class="faq-three__contact-info-icon">
                                                <span class="icon-call"></span>
                                            </div>
                                            <p class="faq-three__contact-info-icon-text">Phone Number</p>
                                        </div>
                                        <div class="faq-three__contact-info-number">
                                            <p><a href="{{ url("tel:+19057210004") }}">(905)-721-0004</a></p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="faq-three__contact-info-icon-box">
                                            <div class="faq-three__contact-info-icon">
                                                <span class="icon-envolope"></span>
                                            </div>
                                            <p class="faq-three__contact-info-icon-text">Email</p>
                                        </div>
                                        <div class="faq-three__contact-info-number">
                                            <p><a href="mailto:info@courticehomehealthcare.com">info@courticehomehealthcare.com</a></p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--Faq Three End -->
    <style>
        /* FAQ: number column + room for the arrow */
        .faq-three .accrodion-title { padding-left: 22px !important; }
        .faq-three .accrodion::before, .faq-three .accrodion::after { display: none !important; }
        .faq-three .accrodion-title { display: grid !important; grid-template-columns: 46px 1fr; column-gap: 10px; align-items: center; padding-right: 78px !important; }
        .faq-three .faq-three-accrodion__count { position: static !important; width: auto !important; margin: 0 !important; transform: none !important; }
        .faq-three .faq-three-accrodion__count::before { position: static !important; display: block; }
        .faq-three .accrodion-title h4 { position: static !important; margin: 0 !important; padding: 0 !important; min-width: 0; font-size: clamp(16px, 2vw, 20px); line-height: 1.35; }
        /* Phone + email as two separate solid cards */
        .faq-three__contact-info { background: transparent !important; box-shadow: none !important; padding: 0 !important; }
        .faq-three__contact-info-list { display: grid !important; gap: 14px; margin: 0; }
        .faq-three__contact-info-list > li { background: #fff; border: 1px solid #eceff3; border-radius: 14px; padding: 16px 20px !important; margin: 0 !important; box-shadow: 0 10px 26px rgba(13, 33, 55, 0.12); }
        .faq-three__contact-info-number p, .faq-three__contact-info-number a { overflow-wrap: anywhere; }
        @media (max-width: 767px) {
            .faq-three__contact-info { position: static !important; margin-top: 16px; width: 100%; }
        }
    </style>


    <!--Brand Two Start -->
    <style>
        .hc-marquee-container {
            overflow: hidden;
            width: 100%;
            padding: 30px 0;
            background: #fff;
            position: relative;
        }
        .hc-marquee-content {
            display: flex;
            width: max-content;
            animation: marquee 25s linear infinite;
        }
        .hc-marquee-item {
            flex-shrink: 0;
            padding: 0 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .hc-marquee-item img {
            max-height: 70px;
            width: auto;
            object-fit: contain;
            transition: all 0.3s ease;
        }
        .hc-marquee-item:hover img {
            transform: scale(1.1);
        }
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .hc-marquee-container:hover .hc-marquee-content {
            animation-play-state: paused;
        }
    </style>

    <section class="brand-two" style="padding-top: 60px; padding-bottom: 60px;">
        <h3 class="section-title__title title-animation" style="text-align: center; margin-bottom: 40px;">Our Suppliers</h3>
        <div class="hc-marquee-container">
            <div class="hc-marquee-content">
                @php
                    $images = $clientImages->count() > 0 ? $clientImages : null;
                @endphp
                @if($images)
                    @foreach($images as $img)
                        <div class="hc-marquee-item"><img src="{{ asset($img->image_path) }}" alt="Supplier Logo"></div>
                    @endforeach
                    @foreach($images as $img)
                        <div class="hc-marquee-item"><img src="{{ asset($img->image_path) }}" alt="Supplier Logo"></div>
                    @endforeach
                @else
                    @for($i = 0; $i < 2; $i++)
                        <div class="hc-marquee-item"><img src="{{ asset("/assets/images/brand/brand-2-1.png") }}" alt=""></div>
                        <div class="hc-marquee-item"><img src="{{ asset("/assets/images/brand/brand-2-2.png") }}" alt=""></div>
                        <div class="hc-marquee-item"><img src="{{ asset("/assets/images/brand/brand-2-3.png") }}" alt=""></div>
                        <div class="hc-marquee-item"><img src="{{ asset("/assets/images/brand/brand-2-4.png") }}" alt=""></div>
                        <div class="hc-marquee-item"><img src="{{ asset("/assets/images/brand/brand-2-5.png") }}" alt=""></div>
                    @endfor
                @endif
            </div>
        </div>
    </section>
    <!--Brand Two End -->

    <!--Video One Start -->
    <!--<section class="video-one">-->
    <!--    <div class="container">-->
    <!--        <div class="row">-->
    <!--            <div class="col-xl-6 col-lg-6">-->
    <!--                <div class="video-one__left wow slideInLeft" data-wow-delay="100ms" data-wow-duration="2500ms">-->
    <!--                    <div class="video-one__img">-->
    <!--                        <img src="{{ asset("/assets/images/resources/video-one-img-1.jpg") }}" alt="">-->
    <!--                        <a href="https://www.youtube.com/watch?v=Get7rqXYrbQ"-->
    <!--                            class="video-one__round-text-box video-popup">-->
    <!--                            <div class="video-one__round-text-box-inner">-->
    <!--                                <div class="video-one__curved-circle rotate-me">-->
    <!--                                    Dentalcare Care Since 2010.-->
    <!--                                </div>-->
    <!--                                <div class="video-one__video-icon">-->
    <!--                                    <span class="icon-play"></span>-->
    <!--                                    <i class="ripple"></i>-->
    <!--                                </div>-->
    <!--                            </div>-->
    <!--                        </a>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="col-xl-6 col-lg-6">-->
    <!--                <div class="video-one__right">-->
    <!--                    <div class="video-one__right">-->
    <!--                        <div class="video-one__content-box">-->
    <!--                            <div class="video-one__content-icon">-->
    <!--                                <span class="icon-teeth"></span>-->
    <!--                            </div>-->
    <!--                            <h3 class="video-one__content-title">Gentle Touch Dental Care</h3>-->
    <!--                            <p class="video-one__content-text">Dental care is essential for maintaining oral <br>-->
    <!--                                health-->
    <!--                                and overall well-being</p>-->
    <!--                            <div class="video-one__btn-box">-->
    <!--                                <a href="{{ url("contact") }}" class="thm-btn">Contact Us<span-->
    <!--                                        class="icon-arrow-right"></span> </a>-->
    <!--                            </div>-->
    <!--                            <div class="video-one__shape-1 float-bob-y">-->
    <!--                                <img src="{{ asset("/assets/images/shapes/video-one-shape-1.png") }}" alt="">-->
    <!--                            </div>-->
    <!--                        </div>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->
    <!--Video One End -->

{{-- HIDDEN until real testimonials:     <!--Testimonial Four Start -->
    <section class="testimonial-four">
        <div class="container">
            <div class="section-title text-center sec-title-animation animation-style1">
                <h6 class="section-title__tagline">our Testimonials</h6>
                <h3 class="section-title__title title-animation">What Clients Say
                </h3>
            </div>
            <div class="testimonial-four__carousel owl-theme owl-carousel">
                <!--Testimonial Four Single Start-->
                <div class="testimonial-four__single">
                    <div class="testimonial-four__quote">
                        <span class="icon-quote-2"></span>
                    </div>
                    <div class="testimonial-four__client-info">
                        <div class="testimonial-four__client-img">
                            <img src="{{ asset("/assets/images/testimonial/testimonial-4-1.jpg") }}" alt="">
                        </div>
                        <div class="testimonial-four__client-content">
                            <h3><a href="{{ url("testimonials") }}">Floyd Miles</a></h3>
                            <p>Marketing Coordinator</p>
                        </div>
                    </div>
                    <p class="testimonial-four__text">maintaining oral health through practices such as the regular
                        check-a ups, cleanings, and treatments for teeth and an gums.</p>
                </div>
                <!--Testimonial Four Single End-->
                <!--Testimonial Four Single Start-->
                <div class="testimonial-four__single">
                    <div class="testimonial-four__quote">
                        <span class="icon-quote-2"></span>
                    </div>
                    <div class="testimonial-four__client-info">
                        <div class="testimonial-four__client-img">
                            <img src="{{ asset("/assets/images/testimonial/testimonial-4-2.jpg") }}" alt="">
                        </div>
                        <div class="testimonial-four__client-content">
                            <h3><a href="{{ url("testimonials") }}">David Ham</a></h3>
                            <p>Manager</p>
                        </div>
                    </div>
                    <p class="testimonial-four__text">maintaining oral health through practices such as the regular
                        check-a ups, cleanings, and treatments for teeth and an gums.</p>
                </div>
                <!--Testimonial Four Single End-->
                <!--Testimonial Four Single Start-->
                <div class="testimonial-four__single">
                    <div class="testimonial-four__quote">
                        <span class="icon-quote-2"></span>
                    </div>
                    <div class="testimonial-four__client-info">
                        <div class="testimonial-four__client-img">
                            <img src="{{ asset("/assets/images/testimonial/testimonial-4-2.jpg") }}" alt="">
                        </div>
                        <div class="testimonial-four__client-content">
                            <h3><a href="{{ url("testimonials") }}">David Ham</a></h3>
                            <p>Manager</p>
                        </div>
                    </div>
                    <p class="testimonial-four__text">maintaining oral health through practices such as the regular
                        check-a ups, cleanings, and treatments for teeth and an gums.</p>
                </div>
                <!--Testimonial Four Single End-->
            </div>
        </div>
    </section>
    <!--Testimonial Four End --> --}}

    {{-- Google reviews (stays empty until the Trustindex code is pasted into components/google-reviews.blade.php) --}}
    @include('components.google-reviews')

    <!--Visit Us Start -->
    <section class="visit-us">
        <div class="container">
            <div class="section-title text-center sec-title-animation animation-style1">
                <h6 class="section-title__tagline">Find Us</h6>
                <h3 class="section-title__title title-animation">Visit Our Courtice Store</h3>
            </div>
            <div class="visit-us__grid">
                <div class="visit-us__map">
                    <iframe title="Courtice Home Health Care on Google Maps"
                        src="https://www.google.com/maps?q=1423+King+St+E+Unit+5,+Courtice,+ON+L1E+2J6&amp;output=embed"
                        loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
                <div class="visit-us__card">
                    <h4>Courtice Home Health Care</h4>
                    <ul class="visit-us__list">
                        <li><i class="fa fa-map-marker-alt"></i><span>1423 King St E Unit 5,<br>Courtice, ON L1E 2J6</span></li>
                        <li><i class="fa fa-phone"></i><span><a href="tel:+19057210004">(905) 721-0004</a></span></li>
                        <li><i class="fa fa-envelope"></i><span><a href="mailto:info@courticehomehealthcare.com">info@courticehomehealthcare.com</a></span></li>
                        <li><i class="fa fa-clock"></i><span>Mon&ndash;Fri: 9 am &ndash; 5 pm<br>Saturday: 11 am &ndash; 2 pm<br>Sunday: Closed</span></li>
                    </ul>
                    <a class="thm-btn visit-us__btn" target="_blank" rel="noopener"
                        href="https://www.google.com/maps/dir/?api=1&amp;destination=1423+King+St+E+Unit+5,+Courtice,+ON+L1E+2J6">Get Directions</a>
                </div>
            </div>
        </div>
    </section>
    <style>
        .visit-us { padding: 70px 0 80px; }
        .visit-us__grid { display: grid; grid-template-columns: 1.4fr 1fr; gap: 30px; margin-top: 30px; align-items: stretch; }
        .visit-us__map { border-radius: 20px; overflow: hidden; box-shadow: 0 14px 34px rgba(13, 33, 55, 0.10); min-height: 380px; }
        .visit-us__map iframe { width: 100%; height: 100%; min-height: 380px; border: 0; display: block; }
        .visit-us__card { background: #fff; border: 1px solid #eceff3; border-radius: 20px; padding: 32px; box-shadow: 0 14px 34px rgba(13, 33, 55, 0.06); display: flex; flex-direction: column; }
        .visit-us__card h4 { color: #0D2137; font-weight: 700; margin: 0 0 18px; font-size: 24px; }
        .visit-us__list { list-style: none; padding: 0; margin: 0 0 24px; display: grid; gap: 16px; }
        .visit-us__list li { display: flex; gap: 14px; align-items: flex-start; color: #4a5565; line-height: 1.5; }
        .visit-us__list i { flex: 0 0 34px; width: 34px; height: 34px; border-radius: 50%; background: rgba(212, 88, 26, 0.12); color: #D4581A; display: flex; align-items: center; justify-content: center; font-size: 14px; }
        .visit-us__list a { color: #0D2137; font-weight: 600; text-decoration: none; }
        .visit-us__btn { margin-top: auto; text-align: center; justify-content: center; }
        @media (max-width: 991px) { .visit-us__grid { grid-template-columns: 1fr; } }
    </style>
    <!--Visit Us End -->

    <!--Before And After Start-->
    <!--<section class="before-and-after">-->
    <!--    <div class="container">-->
    <!--        <div class="before-and-after__top">-->
    <!--            <div class="section-title text-left sec-title-animation animation-style2">-->
    <!--                <h6 class="section-title__tagline">SEE THE TRANSFORMATION</h6>-->
    <!--                <h3 class="section-title__title title-animation">Stunning results that showcase<br> the-->
    <!--                    lifechanging impact-->
    <!--                </h3>-->
    <!--            </div>-->
    <!--            <div class="before-and-after__btn-box">-->
    <!--                <a href="{{ url("contact") }}" class="thm-btn">Contact Us <span class="icon-right-arrow"></span> </a>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--        <div class="before-and-after__inner">-->
    <!--            <div class="before-and-after__img-box">-->
    <!--                <div class="before-after">-->
    <!--                    <div class="before-after-twentytwenty" id="wrinkle-before-after">-->
    <!--                        <img src="{{ asset("/assets/images/resources/before-and-after-img.jpg") }}" alt="">-->
    <!--                        <img src="{{ asset("/assets/images/resources/before-and-after-img-2.jpg") }}" alt="">-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->
    <!--Before And After End-->

    <!--Contact Two Start -->
    <section class="contact-two">
        <div class="contact-two__bg-color">
            <div class="contact-two__bg-shape"
                style="background-image: url(assets/images/shapes/contact-two-bg-shape.png);"></div>
        </div>
        <div class="container">
            <div class="section-title text-center sec-title-animation animation-style1">
                <!-- <h6 class="section-title__tagline">Contact Us</h6> -->
               
           
            </div>
            <!-- <p class="contact-two__text text-center">Dental care is essential for maintaining oral health and
                                                                                                                                            overall
                                                                                                                                            well-being.<br> Regular check-ups, cleanings, and treatments </p> -->
            <div class="contact-two__inner">
                <div class="row">
                    <div class="col-xl-7 col-lg-7">
                        <div class="contact-two__left">
                             <h3 class="section-title__title title-animation" style="text-align: center;color:black">Contact us
                </h3>
                                 <p style="font-size:20px;padding-top:15px;padding-bottom:15px;text-align:center">
                                    If you have questions; Let’s Talk Complete the form; and let’s talk about how <span style="color: #00bdd6;">CHHC</span> can help.
                                </p>
                            <!-- <h3 class="contact-two__title">Shop our Products</h3> -->
                            @if (session('success'))
                                <div class="alert alert-success mb-3">{{ session('success') }}</div>
                            @endif
                            <form id="contactSubmitForm" class="contact-form-validated contact-two__form" method="POST"
                                action="{{ route('contact.submit') }}" novalidate="novalidate">
                                @csrf
                                <div class="row">

                                    <div class="col-xl-6 col-lg-6 col-md-6">
                                        <div class="contact-two__input-box">
                                            <input type="text" name="first_name" placeholder="First Name"
                                                value="{{ old('first_name') }}" required="">
                                        </div>
                                        @error('first_name') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6">
                                        <div class="contact-two__input-box">
                                            <input type="text" name="last_name" placeholder="Last Name"
                                                value="{{ old('last_name') }}">
                                        </div>
                                        @error('last_name') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6">
                                        <div class="contact-two__input-box">
                                            <input type="email" name="email" placeholder="E-mail" value="{{ old('email') }}"
                                                required="">
                                        </div>
                                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6">
                                        <div class="contact-two__input-box">
                                            <input type="tel" id="phoneInput" name="phone_display" placeholder="Phone Number"
                                                value="{{ old('phone') }}" required="">
                                            <input type="hidden" name="phone" id="phoneHidden">
                                        </div>
                                        @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <div class="col-xl-6 col-lg-6 col-md-6">
                                        <div class="contact-two__input-box">
                                            <input type="text" name="subject" placeholder="Subject"
                                                value="{{ old('subject') }}" required="">
                                        </div>
                                        @error('subject') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <div class="col-xl-6 col-lg-6 col-md-6">
                                        <div class="contact-two__input-box" style="position: relative; margin-bottom: 20px;">
                                            <select name="service" class="form-control ignore" >
                                                <option value="" style="color: var(--careon-gray);">Select Service You Are Interested In</option>
                                                <option value="In-Store Shopping" {{ old('service') == 'In-Store Shopping' ? 'selected' : '' }}>In-Store Shopping</option>
                                                <option value="Online Shopping" {{ old('service') == 'Online Shopping' ? 'selected' : '' }}>Online Shopping</option>
                                                <option value="Product Rentals – Breast Pumps" {{ old('service') == 'Product Rentals – Breast Pumps' ? 'selected' : '' }}>Product Rentals – Breast Pumps</option>
                                                <option value="Product Rentals – Hospital Beds" {{ old('service') == 'Product Rentals – Hospital Beds' ? 'selected' : '' }}>Product Rentals – Hospital Beds</option>
                                                <option value="Compression Services" {{ old('service') == 'Compression Services' ? 'selected' : '' }}>Compression Services</option>
                                                <option value="Professional Fittings" {{ old('service') == 'Professional Fittings' ? 'selected' : '' }}>Professional Fittings</option>
                                                <option value="General Inquiry" {{ old('service') == 'General Inquiry' ? 'selected' : '' }}>General Inquiry</option>
                                            </select>
                                            <span class="fa fa-angle-down" style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); font-size: 18px; color: var(--careon-base); pointer-events: none; z-index: 2;"></span>
                                        </div>
                                        @error('service')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <!-- <div class="col-xl-6 col-lg-6 col-md-6">
                                                                                                                                                                    <div class="contact-two__input-box">
                                                                                                                                                                        <input type="text" name="time" placeholder="Chose A Time">
                                                                                                                                                                    </div>
                                                                                                                                                                </div> -->
                                    <div class="col-xl-12">
                                        <div class="contact-two__input-box text-message-box">
                                            <textarea name="message" placeholder="Message">{{ old('message') }}</textarea>
                                        </div>
                                        @error('message') <small class="text-danger">{{ $message }}</small> @enderror
                                        <div class="contact-two__btn-box" style="padding-top: 20px;">
                                            <button id="contactSubmitBtn" type="submit" class="thm-btn">Submit<span
                                                    class="icon-plus"></span></button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <div class="result"></div>
                        </div>
                    </div>
                    <div class="col-xl-5 col-lg-5">
                        <div class="contact-two__right">
                            <div class="contact-two__img">
                                <img src="{{ asset("/assets/images/contactus.png") }}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--Contact Two End -->

    <!--Blog Four Start -->
    <section class="blog-four">
        <div class="container">
            <div class="section-title text-center sec-title-animation animation-style1">
                <h6 class="section-title__tagline">Our Latest Blog and news</h6>
                <h3 class="section-title__title title-animation">Check Our Latest Articles<br> & news
                </h3>
            </div>
            <div class="row">
                @foreach($blogs as $index => $blog)
                    @php
                        $animationClass = 'fadeInUp';
                        if ($index == 0)
                            $animationClass = 'fadeInLeft';
                        if ($index == 2)
                            $animationClass = 'fadeInRight';
                        $delay = ($index + 1) * 100 . 'ms';
                    @endphp
                    <div class="col-xl-4 col-lg-4 wow {{ $animationClass }}" data-wow-delay="{{ $delay }}">
                        <div class="blog-four__single">
                            <div class="blog-four__img-box">
                                <div class="blog-four__img">
                                    <img src="{{ $blog->image1 ? (str_contains($blog->image1, 'uploads/') ? asset($blog->image1) : asset('storage/' . $blog->image1)) : 'https://placehold.co/410x410?text=No+Image' }}" alt="{{ $blog->name }}"
                                        style="height:410px; width:100%; object-fit:cover;">
                                </div>
                                <div class="blog-four__content">
                                    <ul class="blog-four__meta list-unstyled">
                                        <li>
                                            <div class="icon">
                                                <span class="icon-user"></span>
                                            </div>
                                            <p> {{ $blog->writtenby ?? 'By Courtice Home Health Care' }}</p>
                                        </li>
                                        <li>
                                            <div class="icon">
                                                <span class="icon-calender"></span>
                                            </div>
                                            <p>{{ $blog->last_updated ? $blog->last_updated->format('d M, Y') : '' }}</p>
                                        </li>
                                    </ul>
                                    <h3 class="blog-four__title">
                                        <a href="{{ route('blog.details', $blog->blogurl) }}">
                                            {{ $blog->name }}
                                        </a>
                                    </h3>
                                    <div class="blog-four__btn-box">
                                        <a href="{{ route('blog.details', $blog->blogurl) }}" class="thm-btn">
                                            Read More <span class="icon-arrow-right"></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>
    <!--Blog Four End -->



    <x-footerThree />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@21.0.8/build/js/intlTelInput.min.js"></script>
    <style>
        .iti { width: 100%; display: block; }
        .iti__selected-dial-code { font-size: 14px; color: #74777c; }
        .iti--separate-dial-code .iti__selected-flag { background: transparent !important; padding-left: 10px; }
        .contact-two__input-box .iti input[type="tel"],
        .contact-two__input-box input[type="text"],
        .contact-two__input-box input[type="email"],
        .contact-two__input-box textarea,
        .contact-two__input-box select {
            background-color: #f2f2f2 !important;
            border: none !important;
            border-radius: 10px !important;
            height: 60px !important;
            padding: 0 20px !important;
            color: #74777c !important;
            font-size: 16px !important;
            width: 100% !important;
            transition: all 0.3s ease;
            outline: none !important;
            display: block;
        }
        .contact-two__input-box .iti input[type="tel"] {
            padding-left: 55px !important;
        }
        .contact-two__input-box select {
            appearance: none !important;
            -webkit-appearance: none !important;
            cursor: pointer !important;
        }
        .contact-two__input-box textarea {
            height: 160px !important;
            padding-top: 15px !important;
        }
        .contact-two__input-box input:focus,
        .contact-two__input-box textarea:focus,
        .contact-two__input-box select:focus {
            background-color: #ebfaff !important; /* Subtle blue tint on focus */
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize intl-tel-input
            var phoneInput = document.getElementById('phoneInput');
            var phoneHidden = document.getElementById('phoneHidden');
            var iti = window.intlTelInput(phoneInput, {
                initialCountry: 'ca',
                preferredCountries: ['ca', 'us', 'gb', 'in', 'au', 'sg'],
                separateDialCode: true,
                utilsScript: 'https://cdn.jsdelivr.net/npm/intl-tel-input@21.0.8/build/js/utils.js'
            });

            var form = document.getElementById('contactSubmitForm');
            var submitBtn = document.getElementById('contactSubmitBtn');
            if (!form || !submitBtn) return;

            var originalBtnHTML = submitBtn.innerHTML;

            form.addEventListener('submit', function (e) {
                e.preventDefault();

                // Clear previous errors & alerts
                form.querySelectorAll('.ajax-error').forEach(function(el) { el.remove(); });
                form.querySelectorAll('.ajax-alert').forEach(function(el) { el.remove(); });

                // Show spinner
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Submitting...';

                // Set full international phone number
                phoneHidden.value = iti.getNumber();

                var formData = new FormData(form);

                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(function (response) {
                    if (response.ok) return response.json();
                    if (response.status === 422) {
                        return response.json().then(function (data) {
                            throw { validation: true, errors: data.errors };
                        });
                    }
                    throw { validation: false };
                })
                .then(function (data) {
                    // Success
                    form.reset();
                    var alert = document.createElement('div');
                    alert.className = 'alert alert-success mt-3 ajax-alert';
                    alert.textContent = data.message || 'Submitted successfully!';
                    form.appendChild(alert);
                    setTimeout(function () { alert.remove(); }, 5000);
                })
                .catch(function (err) {
                    if (err && err.validation && err.errors) {
                        Object.keys(err.errors).forEach(function (field) {
                            var input = form.querySelector('[name="' + field + '"]');
                            if (input) {
                                var small = document.createElement('small');
                                small.className = 'text-danger d-block ajax-error';
                                small.textContent = err.errors[field][0];
                                input.closest('.col-xl-6, .col-xl-12, .col-lg-6, .col-md-6')?.appendChild(small);
                            }
                        });
                    } else {
                        var alert = document.createElement('div');
                        alert.className = 'alert alert-danger mt-3 ajax-alert';
                        alert.textContent = 'Something went wrong. Please try again.';
                        form.appendChild(alert);
                        setTimeout(function () { alert.remove(); }, 5000);
                    }
                })
                .finally(function () {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnHTML;
                });
            });
        });
    </script>
@endsection
