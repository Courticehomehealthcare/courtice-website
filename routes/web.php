<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CareersController;
use App\Http\Controllers\Admin\SubscriberController;

Route::get('/', [HomeController::class, 'index4'])->name('index4');

// ===== PUBLIC PAGES =====
Route::get('about', [PagesController::class, 'about'])->name('about');
Route::get('doctor', [PagesController::class, 'doctor'])->name('doctor');
Route::get('doctor-carousel', [PagesController::class, 'doctor_carousel'])->name('doctor-carousel');
Route::get('doctor-details', [PagesController::class, 'doctor_details'])->name('doctor-details');
Route::get('project', [PagesController::class, 'project'])->name('project');
Route::get('project-carousel', [PagesController::class, 'project_carousel'])->name('project-carousel');
Route::get('project-details', [PagesController::class, 'project_details'])->name('project-details');
Route::get('testimonials', [PagesController::class, 'testimonials'])->name('testimonials');
Route::get('testimonial-carousel', [PagesController::class, 'testimonial_carousel'])->name('testimonial-carousel');
Route::get('pricing', [PagesController::class, 'pricing'])->name('pricing');
Route::get('appoinment', [PagesController::class, 'appoinment'])->name('appoinment');
Route::get('faq', [PagesController::class, 'faq'])->name('faq');
Route::get('services', [PagesController::class, 'services'])->name('services');
// ===== LEGACY URL CLEANUP (SEO) =====
// Old WordPress pages / retired pages -> closest live page (301). Must stay ABOVE services/{slug}.
Route::redirect('about-us', '/about', 301);
Route::redirect('contact-us', '/contact', 301);
Route::redirect('terms', '/terms-conditions', 301);
Route::redirect('privacy', '/privacy-policy', 301);
Route::redirect('get-financing-for-your-assistive-home-care-equipment', '/blog/assistive-devices-program-adp-ontario-how-to-apply', 301);
Route::redirect('bathroom-shower-safety-tips-for-seniors-and-carers', '/blog/home-safety-checklist-seniors-10-modifications', 301);
Route::redirect('services/mobility-aids', '/rental/walker-rollator-rentals', 301);
Route::redirect('services/bath-safety', '/services/online-shopping', 301);
Route::redirect('services/home-safety', '/services/online-shopping', 301);
Route::redirect('services/incontinence', '/services/online-shopping', 301);
Route::redirect('services/scrubs-and-personal-care', '/services/online-shopping', 301);
Route::redirect('services/online-in-store-shipping-options', '/services/online-shopping', 301);
Route::redirect('services/compression-and-bracing', '/services/in-store-shopping-expert-consultations', 301);
Route::redirect('services/compression-services', '/services/in-store-shopping-expert-consultations', 301);
Route::redirect('services/professional-fittings-for-braces-supports', '/services/in-store-shopping-expert-consultations', 301);

// Old WordPress shop / feeds / wp-* paths: gone for good (410 tells Google to drop them quickly).
Route::any('{legacy}', function () {
    return response('<!doctype html><meta charset="utf-8"><meta name="robots" content="noindex"><title>Page removed</title><h1>This page has been removed</h1><p><a href="/">Back to Courtice Home Health Care</a></p>', 410);
})->where('legacy', '(product|product-category|wp-json|wp-includes|wp-content|comments|feed|wp-[a-z\-]+\.php)(/.*)?');

// Rentals: /rental (hub) and /rental/{slug}
Route::get('rental', function () { return app(PagesController::class)->service_details('product-rentals'); })->name('rental.hub');
Route::get('rental/{slug}', [PagesController::class, 'service_details'])->where('slug', '[A-Za-z0-9_\-]+')->name('rental.details');
Route::get('services/{slug}', [PagesController::class, 'service_details'])->where('slug', '.*')->name('services.details');
Route::get('service-carousel', [PagesController::class, 'service_carousel'])->name('service-carousel');


Route::redirect('coming-soon', '/products', 301)->name('coming-soon');

// ===== PRODUCTS =====
// SHOP-LAUNCH: restore the two commented routes below and delete the two redirects (also re-enable the category/product sync and robots rules).
Route::get('/products', [PagesController::class, 'collections'])->name('collections');
Route::get('/products/{slug}', [PagesController::class, 'products'])->name('products');
Route::get('/product-details/{slug}', [PagesController::class, 'product_details'])->name('product-details');

// ===== CART =====
Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove', [App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update', [App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
Route::post('/cart/buy-now', [App\Http\Controllers\CartController::class, 'buyNow'])->name('cart.buy-now');
Route::post('/cart/checkout', [App\Http\Controllers\CartController::class, 'checkout'])->name('checkout');
Route::get('/checkout', fn() => redirect()->route('cart'));

Route::get('wishlist', [PagesController::class, 'wishlist'])->name('wishlist');

// ===== PUBLIC USER AUTH (ECOMMERCE) 🛒 =====
Route::get('sign-up', [PagesController::class, 'sign_up'])->name('sign-up');
Route::post('sign-up', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('sign-up.post');

Route::get('login', [PagesController::class, 'login'])->name('login');
Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
// Password reset
Route::get('forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
Route::get('reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:5,1')->name('password.update');
// Email verification notice and resend
Route::get('verify-email-notice', [AuthController::class, 'showVerifyNotice'])->name('verification.notice');
Route::post('verify-email/resend', [AuthController::class, 'resendVerification'])->middleware('throttle:3,1')->name('verification.resend');

Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// ===== ADMIN/CARE AUTH (STAFF) 🔐 =====
Route::get('care/login', [AuthController::class, 'showCareLogin'])->name('care.login');
Route::post('care/login', [AuthController::class, 'careLogin'])->middleware('throttle:5,1')->name('care.login.submit');

// ===== BLOG =====
Route::get('blog', [PagesController::class, 'blog'])->name('blog');
Route::get('blog-carousel', [PagesController::class, 'blog_carousel'])->name('blog-carousel');
Route::get('blog-list', [PagesController::class, 'blog_list'])->name('blog-list');
Route::get('blog-list-2', [PagesController::class, 'blog_list_2'])->name('blog-list-2');
Route::get('blog/{slug}', [PagesController::class, 'blog_details'])->name('blog.details');

// ===== CONTACT & CAREERS =====
Route::get('contact', [PagesController::class, 'contact'])->name('contact');
Route::post('contact-submit', [PagesController::class, 'submitContact'])->name('contact.submit');

Route::get('careers', [CareersController::class, 'index'])->name('careers.index');
Route::get('careers/{id}', [CareersController::class, 'show'])->name('careers.show');
Route::post('careers/{id}/apply', [CareersController::class, 'apply'])->name('careers.apply');

// ===== UTILITIES =====
Route::post('/subscribe', [SubscriberController::class, 'subscribe'])->name('subscribe');

Route::get('/sitemap.xml', [App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap');

// ===== STATIC PAGES (CATCH-ALL) =====

// Email Verification Route
Route::get('/verify-email/{id}/{hash}', [AuthController::class, 'verifyEmail'])->middleware(['signed', 'throttle:6,1'])->name('verify.email');
Route::get('/{slug}', [PagesController::class, 'staticPage'])->name('static.page');

// ===== 404 FALLBACK =====
Route::fallback([PagesController::class, 'not_found']);

// Email Verification Route
