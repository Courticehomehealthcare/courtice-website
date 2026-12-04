<?php

return [
    // Highest listed (pre-tax) price, in CAD, that can be bought online.
    // Anything priced above this shows the price but is bought in store.
    'online_max_price' => 300,

    // Only products carrying this Shopify tag are listed in the shop (and only categories that
    // contain at least one). Leave empty to list everything. Set SHOP_VISIBLE_TAG=shop-online in .env.
    'visible_tag' => env('SHOP_VISIBLE_TAG'),

    // Never list products that are out of stock (Amara's rule). Set SHOP_HIDE_OUT_OF_STOCK=false to show them again.
    'hide_out_of_stock' => env('SHOP_HIDE_OUT_OF_STOCK', true),
];
