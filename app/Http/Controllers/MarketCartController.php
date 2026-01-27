<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\VarianProduk;

class MarketCartController extends Controller
{
    public function index()
    {
        \Log::info('Cart index - Session ID: ' . session()->getId());
        \Log::info('Cart index - Cart data: ' . json_encode(session()->get('market_cart', [])));
        
        $cart = session()->get('market_cart', []);
        $cartItems = [];
        $total = 0;
        $selectedTotal = 0;

        foreach ($cart as $key => $item) {
            $varian = VarianProduk::with('produk')->find($item['varian_id']);
            if ($varian) {
                $subtotal = $varian->harga_jual_ecer * $item['quantity'];
                $total += $subtotal;
                
                if ($item['selected'] ?? true) {
                    $selectedTotal += $subtotal;
                }
                
                $cartItems[] = [
                    'key' => $key,
                    'varian' => $varian,
                    'quantity' => $item['quantity'],
                    'subtotal' => $subtotal,
                    'selected' => $item['selected'] ?? true
                ];
            }
        }

        return view('market.cart', compact('cartItems', 'total', 'selectedTotal'));
    }

    public function add(Request $request)
    {
        \Log::info('Cart add request', $request->all());
        
        $request->validate([
            'varian_id' => 'required|exists:varian_produks,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $varianId = $request->varian_id;
        $quantity = $request->quantity;
        
        $cart = session()->get('market_cart', []);
        $key = 'varian_' . $varianId;

        \Log::info('Cart before add', ['cart' => $cart, 'key' => $key]);

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $quantity;
        } else {
            $cart[$key] = [
                'varian_id' => $varianId,
                'quantity' => $quantity,
                'selected' => true
            ];
        }

        session()->put('market_cart', $cart);
        
        \Log::info('Cart after add', ['cart' => $cart]);

        return response()->json([
            'success' => true,
            'cart_count' => $this->getCartCount(),
            'message' => 'Produk ditambahkan ke keranjang'
        ]);
    }

    public function update(Request $request, $key)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = session()->get('market_cart', []);
        
        if (isset($cart[$key])) {
            $cart[$key]['quantity'] = $request->quantity;
            session()->put('market_cart', $cart);
        }

        return redirect()->route('market.cart');
    }

    public function toggleSelection(Request $request, $key)
    {
        $cart = session()->get('market_cart', []);
        
        if (isset($cart[$key])) {
            $cart[$key]['selected'] = !$cart[$key]['selected'];
            session()->put('market_cart', $cart);
        }

        return response()->json([
            'success' => true,
            'selected_total' => $this->getSelectedTotal()
        ]);
    }

    public function remove($key)
    {
        $cart = session()->get('market_cart', []);
        
        if (isset($cart[$key])) {
            unset($cart[$key]);
            session()->put('market_cart', $cart);
        }

        return redirect()->route('market.cart');
    }

    public function clear()
    {
        session()->forget('market_cart');
        return redirect()->route('market.cart');
    }

    public function getCartCount()
    {
        $cart = session()->get('market_cart', []);
        $count = count($cart);
        \Log::info('Cart count', ['cart' => $cart, 'count' => $count]);
        return $count;
    }

    public function cartCount()
    {
        return response()->json([
            'count' => $this->getCartCount()
        ]);
    }

    private function getSelectedTotal()
    {
        $cart = session()->get('market_cart', []);
        $total = 0;

        foreach ($cart as $key => $item) {
            if ($item['selected'] ?? true) {
                $varian = VarianProduk::find($item['varian_id']);
                if ($varian) {
                    $total += $varian->harga_jual_ecer * $item['quantity'];
                }
            }
        }

        return $total;
    }
}
