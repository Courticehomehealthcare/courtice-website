<?php
namespace App\Http\Controllers;

use App\Services\ShopifyStorefrontService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private ShopifyStorefrontService $shopify) {}

    /** Highest listed (pre-tax) price an item can have to be bought online. Set in config/shop.php. */
    private function onlineLimit(): float
    {
        return (float) config('shop.online_max_price', 300);
    }

    private function limitMessage(): string
    {
        return 'Items priced over $' . number_format($this->onlineLimit(), 0) .
            ' are sold in store so our team can help you choose. Please call +1 (905) 721-0004 or visit our Courtice store.';
    }

    /** Real prices straight from Shopify (never trust the browser). Returns [variantId => price]. */
    private function variantPrices(array $ids): array
    {
        $ids = array_values(array_unique(array_filter($ids)));
        if (empty($ids)) return [];
        $data = $this->shopify->query(
            'query($ids: [ID!]!) { nodes(ids: $ids) { ... on ProductVariant { id price { amount } } } }',
            ['ids' => $ids]
        );
        $out = [];
        foreach (($data['data']['nodes'] ?? []) as $n) {
            if (is_array($n) && !empty($n['id'])) {
                $out[$n['id']] = (float) ($n['price']['amount'] ?? 0);
            }
        }
        return $out;
    }

    public function index()
    {
        $cart = session()->get('cart', []);
        return view('pages.cart', compact('cart'));
    }

    public function add(Request $request)
    {
        $cart = session()->get('cart', []);
        $variantId = $request->input('variantId');
        $qty = max(1, min(20, (int) $request->input('quantity', 1)));

        // Check the real price with Shopify, not the price the browser sent
        $prices = $this->variantPrices([$variantId]);
        $realPrice = $prices[$variantId] ?? 0;
        if ($realPrice <= 0) {
            return response()->json(['success' => false, 'error' => 'This item is not available to order online. Please call +1 (905) 721-0004.'], 422);
        }
        if ($realPrice > $this->onlineLimit()) {
            return response()->json(['success' => false, 'error' => $this->limitMessage()], 422);
        }

        if (isset($cart[$variantId])) {
            $cart[$variantId]['quantity'] = min(20, $cart[$variantId]['quantity'] + $qty);
        } else {
            $cart[$variantId] = [
                'variantId' => $variantId,
                'quantity'  => $qty,
                'title'     => html_entity_decode($request->input('title')),
                'price'     => $realPrice,
                'image'     => $request->input('image'),
                'slug'      => $request->input('slug'),
            ];
        }

        session()->put('cart', $cart);
        return response()->json(['count' => count($cart), 'success' => true]);
    }

    public function update(Request $request)
    {
        $cart = session()->get('cart', []);
        $variantId = $request->input('variantId');

        if (isset($cart[$variantId])) {
            $change = (int) $request->input('change', 0);
            $newQty = $cart[$variantId]['quantity'] + $change;

            if ($newQty < 1) {
                unset($cart[$variantId]);
            } else {
                $cart[$variantId]['quantity'] = min(20, $newQty);
            }
            session()->put('cart', $cart);
        }

        return redirect()->route('cart');
    }


    public function buyNow(Request $request)
    {
        $variantId = $request->input('variantId');
        $qty = max(1, min(20, (int) $request->input('quantity', 1)));
        if (!$variantId) {
            return response()->json(['error' => 'Missing product variant.'], 422);
        }

        // Verify price server-side and enforce the online order limit
        $priceData = $this->shopify->query(
            'query($id: ID!) { node(id: $id) { ... on ProductVariant { price { amount } } } }',
            ['id' => $variantId]
        );
        $amount = (float) ($priceData['data']['node']['price']['amount'] ?? 0);
        if ($amount <= 0) {
            return response()->json(['error' => 'This item is not available to order online. Please call +1 (905) 721-0004.']);
        }
        if ($amount > $this->onlineLimit()) {
            return response()->json(['error' => $this->limitMessage()]);
        }

        $mutation = <<<GQL
        mutation CreateCart(\$lines: [CartLineInput!]!) {
            cartCreate(input: { lines: \$lines }) {
                cart { id checkoutUrl }
                userErrors { field message }
            }
        }
        GQL;

        $response = $this->shopify->query($mutation, ['lines' => [[
            'merchandiseId' => $variantId,
            'quantity'      => $qty,
        ]]]);

        if (!isset($response['data']['cartCreate'])) {
            return response()->json(['error' => 'Checkout unavailable. Please try again.']);
        }
        $errors = $response['data']['cartCreate']['userErrors'];
        if (!empty($errors)) {
            return response()->json(['error' => $errors[0]['message']]);
        }

        return response()->json(['url' => $response['data']['cartCreate']['cart']['checkoutUrl']]);
    }

    public function remove(Request $request)
    {
        $cart = session()->get('cart', []);
        unset($cart[$request->input('variantId')]);
        session()->put('cart', $cart);
        return back();
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) return back()->with('error', 'Your cart is empty.');

        // Business rule: every item must be listed at or under the online limit.
        // Prices are re-checked with Shopify so an edited cart cannot get past it.
        $prices = $this->variantPrices(array_keys($cart));
        foreach ($cart as $cartVariantId => $cartItem) {
            $real = $prices[$cartVariantId] ?? 0;
            if ($real <= 0 || $real > $this->onlineLimit()) {
                return back()->with('error', ($cartItem['title'] ?? 'An item in your cart') . ': ' . $this->limitMessage());
            }
        }

        $lineItems = collect($cart)->map(fn($item) => [
            'merchandiseId' => $item['variantId'],
            'quantity'      => $item['quantity'],
        ])->values()->toArray();

        $mutation = <<<GQL
        mutation CreateCart(\$lines: [CartLineInput!]!) {
            cartCreate(input: { lines: \$lines }) {
                cart {
                    id
                    checkoutUrl
                }
                userErrors {
                    field
                    message
                }
            }
        }
        GQL;

        $response = $this->shopify->query($mutation, ['lines' => $lineItems]);

        if (!isset($response['data']['cartCreate'])) {
            return back()->with('error', 'Checkout unavailable. Please try again.');
        }

        $errors = $response['data']['cartCreate']['userErrors'];
        if (!empty($errors)) {
            return back()->with('error', $errors[0]['message']);
        }

        $checkoutUrl = $response['data']['cartCreate']['cart']['checkoutUrl'];
        session()->forget('cart');
        return redirect($checkoutUrl);
    }
}
