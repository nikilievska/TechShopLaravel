<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItems;
use App\Models\ItemsInCart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    // Method to display the checkout page
    public function displayCheckout()
    {
        $cart = session('cart', []);
        $totalCost = session('total_cost', 0);

        return view('checkout', compact('cart', 'totalCost'));
    }

    //Method to handle order processing and payment
    public function processOrder(Request $request)
    {
        $paymentMethod = $request->input('payment_method');
        $orderNumber = 'ORD' . strtoupper(uniqid());

        $validatedData = $request->validate([
            'payment_method' => 'required|in:card,person',
            'card_number' => $paymentMethod === 'card' ? 'required|digits:16' : 'nullable',
            'card_name' => $paymentMethod === 'card' ? 'required|string|max:255' : 'nullable',
            'expiry_date' => $paymentMethod === 'card' ? 'required|regex:/^\d{2}\/\d{2}$/' : 'nullable',
            'cvv' => $paymentMethod === 'card' ? 'required|digits_between:3,4' : 'nullable',
        ]);

        $totalCost = session('total_cost', 0);

        // Creating a new order
        $order = new Order();
        $order->users_id = Auth::id();
        $order->total = $totalCost;
        $order->status = 'pending';
        $order->payment_method = $paymentMethod;
        $order->save();

        // Getting cart items
        $cart = session('cart', []);
        foreach ($cart as $key => $item) {
            [$productId] = explode('-', $key);
            $product = Product::find($productId);
            if ($product) {
                OrderItems::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'color' => $item['color'],
                ]);
            }
        }

        // Clear cart and total cost from session
        session()->forget('cart');
        session()->forget('total_cost');

        // Delete cart items from database
        ItemsInCart::where('user_id', Auth::id())->delete();

        // Store order details in session for the confirmation page
        session([
            'orderNumber' => $orderNumber,
            'totalCost' => $totalCost,
        ]);

        return view('order-confirmation', compact('orderNumber', 'totalCost'));
    }
}
