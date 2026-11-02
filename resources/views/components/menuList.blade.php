<ul class="main-menu__list">
    <!-- Home -->
    <li class="{{ Request::is('/') ? 'current' : '' }}">
        <a href="{{ url('/') }}">Home</a>
    </li>

    <!-- Rentals (mega-menu) -->
    <li class="dropdown hc-mega {{ Request::is('rental*') ? 'current' : '' }}">
        <a href="{{ service_url('product-rentals') }}">Rentals</a>
        <ul class="hc-mega__panel">
            <li class="hc-mega__all">
                <a href="{{ service_url('product-rentals') }}"><span class="hc-mega__t">Medical Equipment Rentals</span><span class="hc-mega__d">Everything we rent in Courtice, Oshawa and Durham Region</span></a>
            </li>
            <li><a href="{{ service_url('hospital-bed-rentals') }}"><span class="hc-mega__t">Hospital Bed Rentals</span><span class="hc-mega__d">Bed packages and sizing</span></a></li>
            <li><a href="{{ service_url('power-lift-chair-rentals') }}"><span class="hc-mega__t">Power Lift Chair Rentals</span><span class="hc-mega__d">Rental options and FAQs</span></a></li>
            <li><a href="{{ service_url('wheelchair-transport-chair-rentals') }}"><span class="hc-mega__t">Wheelchair &amp; Transport Chairs</span><span class="hc-mega__d">Models and feature comparison</span></a></li>
            <li><a href="{{ service_url('walker-rollator-rentals') }}"><span class="hc-mega__t">Walkers &amp; Rollators</span><span class="hc-mega__d">Rentals and sales</span></a></li>
            <li><a href="{{ service_url('hospital-grade-breast-pump-rentals') }}"><span class="hc-mega__t">Breast Pump Rentals</span><span class="hc-mega__d">Hospital-grade and portable</span></a></li>
            <li class="hc-mega__cta">
                <span class="hc-mega__ctat">Need help choosing?</span>
                <span class="hc-mega__ctad">Speak with our team about the right equipment for you.</span>
                <a class="hc-mega__call" href="tel:+19057210004">Call (905) 721-0004</a>
            </li>
        </ul>
    </li>

    <!-- Shop Online (mega-menu: shop categories) -->
    <li class="dropdown hc-mega hc-mega--shop {{ Request::is('products*') || Request::is('product-details*') ? 'current' : '' }}">
        <a href="{{ route('collections') }}">Shop Online</a>
        <ul class="hc-mega__panel">
            <li class="hc-mega__all">
                <a href="{{ route('collections') }}"><span class="hc-mega__t">Shop All Products</span><span class="hc-mega__d">Browse every category in our online store</span></a>
            </li>
            <li><a href="{{ url('products/bath-safety') }}"><span class="hc-mega__t">Bath Safety</span></a></li>
            <li><a href="{{ url('products/mobility-aids') }}"><span class="hc-mega__t">Mobility Aids</span></a></li>
            <li><a href="{{ url('products/compression-bracing') }}"><span class="hc-mega__t">Compression &amp; Bracing</span></a></li>
            <li><a href="{{ url('products/daily-living-aids') }}"><span class="hc-mega__t">Daily Living Aids</span></a></li>
            <li><a href="{{ url('products/incontinence-personal-care') }}"><span class="hc-mega__t">Incontinence &amp; Personal Care</span></a></li>
            <li><a href="{{ url('products/home-safety-1') }}"><span class="hc-mega__t">Home Safety</span></a></li>
            <li><a href="{{ url('products/wound-care') }}"><span class="hc-mega__t">Wound Care</span></a></li>
            <li><a href="{{ url('products/scrubs-lab-coats') }}"><span class="hc-mega__t">Scrubs &amp; Lab Coats</span></a></li>
            <li class="hc-mega__cta">
                <span class="hc-mega__ctat">Can't find it?</span>
                <span class="hc-mega__ctad">Call or visit our Courtice store and our team will help you find the right product.</span>
                <a class="hc-mega__call" href="tel:+19057210004">Call (905) 721-0004</a>
            </li>
        </ul>
    </li>

    <!-- Services -->
    <li class="dropdown hc-dd {{ Request::is('services*') ? 'current' : '' }}">
        <a href="{{ url('services') }}">Services</a>
        <ul>
            <li><a href="{{ service_url('in-store-shopping-expert-consultations') }}">In-Store Shopping &amp; Consultations</a></li>
            <li><a href="{{ service_url('online-shopping') }}">Online Shopping</a></li>
            <li><a href="{{ service_url('funding-insurance') }}">Funding &amp; Insurance</a></li>
            <li><a href="{{ service_url('healthcare-professionals') }}">Healthcare Professionals</a></li>
        </ul>
    </li>

    <!-- Resources -->
    <li class="dropdown hc-dd {{ Request::is('blog*', 'careers*', 'terms-conditions', 'privacy-policy', 'rental-policy', 'return-policy', 'shipping-policy', 'accessibility') ? 'current' : '' }}">
        <a href="#">Resources</a>
        <ul>
            <li><a href="{{ url('blog') }}">Blogs</a></li>
            <li><a href="{{ route('careers.index') }}">Careers</a></li>
            <li><a href="{{ url('terms-conditions') }}">Terms &amp; Conditions</a></li>
            <li><a href="{{ url('privacy-policy') }}">Privacy Policy</a></li>
            <li><a href="{{ url('rental-policy') }}">Rental Policy</a></li>
            <li><a href="{{ url('return-policy') }}">Return Policy</a></li>
            <li><a href="{{ url('shipping-policy') }}">Shipping Policy</a></li>
            <li><a href="{{ url('accessibility') }}">Accessibility</a></li>
        </ul>
    </li>

    <!-- About Us -->
    <li class="{{ Request::is('about') ? 'current' : '' }}">
        <a href="{{ url('about') }}">About Us</a>
    </li>

    <!-- Contact -->
    <li class="{{ Request::is('contact') ? 'current' : '' }}">
        <a href="{{ url('contact') }}">Contact</a>
    </li>
</ul>