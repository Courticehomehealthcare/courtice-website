<?php

// Single source of truth for the shop category bar (desktop) and the Shop Online dropdown (mobile).
// Links point at /products?tag=<tags>; the tags are applied to products in Shopify (menu-*, seg-*).
// 'tags' with several entries are OR-ed. A column's 'all' tag lists the whole segment.
// 'service' links go to an existing /services page instead of a tag listing.
// 'badge' => 'try' shows "Try at our store".

return [
    'groups' => [
        [
            'key' => 'mobility',
            'tags' => ['seg-walkers-rollators', 'seg-canes-crutches', 'seg-wheelchairs-transport-lift-chairs'],
            'image' => 'mobility-aids',
            'label' => 'Mobility Aids',
            'columns' => [
                ['title' => 'Walkers & Rollators', 'all' => 'seg-walkers-rollators', 'links' => [
                    ['label' => 'Rollators', 'tags' => ['menu-rollators']],
                    ['label' => 'Walkers', 'tags' => ['menu-walkers']],
                ]],
                ['title' => 'Canes & Crutches', 'all' => 'seg-canes-crutches', 'links' => [
                    ['label' => 'Canes', 'tags' => ['menu-canes', 'menu-quad-canes']],
                    ['label' => 'Crutches', 'tags' => ['menu-crutches']],
                ]],
                ['title' => 'Wheelchairs & Chairs', 'all' => 'seg-wheelchairs-transport-lift-chairs', 'links' => [
                    ['label' => 'Manual wheelchairs', 'tags' => ['menu-manual-wheelchairs']],
                    ['label' => 'Transport chairs', 'tags' => ['menu-transport-chairs']],
                    ['label' => 'Lift chairs', 'tags' => ['menu-lift-chairs'], 'badge' => 'try'],
                ]],
            ],
            'promo' => ['title' => 'Not sure what fits?', 'text' => 'Talk to our team about the right size and fit, or ask your OT or PT to send a recommendation.', 'cta' => 'Book a consultation', 'url' => 'service:in-store-shopping-expert-consultations'],
        ],
        [
            'key' => 'scooters',
            'tags' => ['seg-scooters-try-at-our-store'],
            'image' => 'wheelchairs-power-scooters',
            'label' => 'Scooters',
            'badge' => 'Try in store',
            'columns' => [
                ['title' => 'Scooters', 'all' => 'seg-scooters-try-at-our-store', 'links' => [
                    ['label' => 'Mobility scooters', 'tags' => ['menu-scooters'], 'badge' => 'try'],
                ]],
            ],
            'promo' => ['title' => 'Try before you buy', 'text' => 'Scooters fit best when tried in person. Visit our Courtice store or call us to see what is available.', 'cta' => 'Visit our store', 'url' => 'service:in-store-shopping-expert-consultations'],
        ],
        [
            'key' => 'bath',
            'tags' => ['seg-bath-safety'],
            'image' => 'bath-safety',
            'label' => 'Bath & Home Safety',
            'columns' => [
                ['title' => 'Bathroom Safety', 'all' => 'seg-bath-safety', 'links' => [
                    ['label' => 'Shower chairs & stools', 'tags' => ['menu-shower-chairs-stools']],
                    ['label' => 'Bath lifts & transfers', 'tags' => ['menu-bath-lifts-transfers']],
                    ['label' => 'Grab bars', 'tags' => ['menu-grab-bars']],
                    ['label' => 'Toilet safety', 'tags' => ['menu-toilet-safety']],
                ]],
            ],
            'promo' => ['title' => 'Bathroom safety help', 'text' => 'Choosing a shower chair, grab bar or raised seat? Our team can help you pick the right one.', 'cta' => 'Ask our team', 'url' => 'contact'],
        ],
        [
            'key' => 'compression',
            'tags' => ['seg-braces', 'seg-compression', 'seg-walking-boots-ortho'],
            'image' => 'compression-bracing',
            'label' => 'Compression & Bracing',
            'columns' => [
                ['title' => 'Braces', 'all' => 'seg-braces', 'links' => [
                    ['label' => 'Knee & ankle', 'tags' => ['menu-knee-ankle']],
                    ['label' => 'Elbow & wrist', 'tags' => ['menu-elbow-wrist']],
                    ['label' => 'Back & neck', 'tags' => ['menu-back-neck']],
                ]],
                ['title' => 'Compression', 'all' => 'seg-compression', 'links' => [
                    ['label' => 'Medical compression', 'tags' => ['menu-medical-compression']],
                    ['label' => 'Everyday compression', 'tags' => ['menu-everyday-compression']],
                ]],
                ['title' => 'Boots & Ortho', 'all' => 'seg-walking-boots-ortho', 'links' => [
                    ['label' => 'Walking boots', 'tags' => ['menu-walking-boots']],
                ]],
            ],
            'promo' => ['title' => 'Professional fittings', 'text' => 'The right size matters for braces and stockings. Book a fitting with our team.', 'cta' => 'Book a fitting', 'url' => 'service:in-store-shopping-expert-consultations'],
        ],
        [
            'key' => 'incontinence',
            'tags' => ['seg-incontinence-starter-set'],
            'image' => 'incontinence-personal-care',
            'label' => 'Incontinence',
            'columns' => [
                ['title' => 'Everyday Protection', 'all' => 'seg-incontinence-starter-set', 'links' => [
                    ['label' => 'Underwear', 'tags' => ['menu-underwear']],
                    ['label' => 'Briefs', 'tags' => ['menu-briefs']],
                ]],
            ],
            'promo' => ['title' => 'Need help choosing?', 'text' => 'Size and absorbency matter. Call or visit and our team will help you find the right fit.', 'cta' => 'Contact us', 'url' => 'contact'],
        ],
        [
            'key' => 'beds',
            'tags' => ['seg-hospital-beds-accessories'],
            'image' => 'hospital-beds',
            'label' => 'Beds & Patient Care',
            'columns' => [
                ['title' => 'Hospital Beds & Accessories', 'all' => 'seg-hospital-beds-accessories', 'links' => [
                    ['label' => 'Home hospital beds', 'tags' => ['menu-home-hospital-beds']],
                    ['label' => 'Mattresses', 'tags' => ['menu-mattresses']],
                    ['label' => 'Bed rails', 'tags' => ['menu-bed-rails']],
                ]],
            ],
            'promo' => ['title' => 'Call to order', 'text' => 'Beds need sizing, delivery and setup. Our team will go through it with you.', 'cta' => 'Connect with a specialist', 'url' => 'contact'],
        ],
        [
            'key' => 'rentals',
            'tags' => [],
            'image' => '',
            'label' => 'Rentals',
            'columns' => [
                ['title' => 'Rent Equipment', 'links' => [
                    ['label' => 'Hospital beds', 'service' => 'hospital-bed-rentals'],
                    ['label' => 'Wheelchairs & transport chairs', 'service' => 'wheelchair-transport-chair-rentals'],
                    ['label' => 'Power lift chairs', 'service' => 'power-lift-chair-rentals'],
                    ['label' => 'Walkers & rollators', 'service' => 'walker-rollator-rentals'],
                    ['label' => 'Breast pumps', 'service' => 'hospital-grade-breast-pump-rentals'],
                ]],
            ],
            'promo' => ['title' => 'Need help choosing?', 'text' => 'Speak with our team about the right equipment for you.', 'cta' => 'All rentals', 'url' => 'service:product-rentals'],
        ],
    ],

    // Old Shopify collection URLs -> new tag listing (301). null = not in the curated shop, send to /products.
    'legacy_redirects' => [
        'bath-safety' => ['seg-bath-safety'],
        'mobility-aids' => ['seg-walkers-rollators', 'seg-canes-crutches', 'seg-wheelchairs-transport-lift-chairs'],
        'compression-bracing' => ['seg-braces', 'seg-compression', 'seg-walking-boots-ortho'],
        'incontinence-personal-care' => ['seg-incontinence-starter-set'],
        'hospital-beds' => ['seg-hospital-beds-accessories'],
        'wheelchairs-power-scooters' => ['seg-wheelchairs-transport-lift-chairs', 'seg-scooters-try-at-our-store'],
        'power-lift-chairs' => ['menu-lift-chairs'],
        'daily-living-aids' => null,
        'home-safety-1' => null,
        'wound-care' => null,
        'scrubs-lab-coats' => null,
    ],
];
