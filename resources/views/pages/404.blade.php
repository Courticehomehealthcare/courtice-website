@extends('layouts.layout-inner-page')
@section('title', 'Page not found | Courtice Home Health Care')
@php
    $css = '<link rel="stylesheet" href="' . asset('assets/css/module-css/error-page.css') . '"/>
            <link rel="stylesheet" href="' . asset('assets/css/module-css/page-header.css') . '"/>';
    $title = 'Page not found';
    $subtitle = 'Page not found';
@endphp
@section('content')

<x-strickyHeader/>

    <!--Error Page Start-->
    <section class="error-page">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="error-page__inner">
                        <div class="error-page__title-box">
                            <h2 class="error-page__title">404</h2>
                        </div>
                        <h1 class="error-page__tagline" style="font-size:34px;">Sorry, we can't find that page</h1>
                        <p class="error-page__text">The link may be old or mistyped. You can head back to our shop or rentals, or call us and we'll help you find what you need: <a href="tel:+19057210004"><strong>(905) 721-0004</strong></a>.</p>
                        <div class="error-page__btn-box" style="display:flex;flex-wrap:wrap;gap:12px;justify-content:center;">
                            <a href="{{ url('/') }}" class="thm-btn">Back to home<span class="icon-right-arrow"></span></a>
                            <a href="{{ url('/products') }}" class="thm-btn">Shop products<span class="icon-right-arrow"></span></a>
                            <a href="{{ url('/rental') }}" class="thm-btn">Rentals<span class="icon-right-arrow"></span></a>
                            <a href="{{ url('/contact') }}" class="thm-btn">Contact us<span class="icon-right-arrow"></span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--Error Page End-->

<x-footerThree />
<x-mobileMenu/>
<x-searchPopup/>
<x-scroll-to-top/>
@endsection