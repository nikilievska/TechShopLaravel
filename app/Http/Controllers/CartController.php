<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ItemsInCart;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller{

    private function CalculateTotal($cart)
    {
        return collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
    }

    public function addToCart(Request $request, Product $product)
    {
        if (!$product) {
            return redirect()->back()->with('error', 'Product not found.');
        }

        $selectedColor = $request->input('color');
        $userId = Auth::id();

        // checks if the user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'You must be logged in to add to cart.');
        }

        // retrieve existing cart session
        $cart = session('cart', []);

        // check if product is already in the database cart
        $cartItem = ItemsInCart::where('user_id', $userId)
            ->where('product_id', $product->id)
            ->where('color', $selectedColor)
            ->first();

        if ($cartItem) {
            $cartItem->increment('quantity');

            // update total cost
            $cartItem->update([
                'total_cost' => $cartItem->quantity * $cartItem->price,
            ]);
        } else {
            // define cost before using the variable
            $totalCost = $product->price * 1;

            // add new item to the database cart
            ItemsInCart::create([
                'user_id' => $userId,
                'image_URL' => $product->image_URL,
                'product_id' => $product->id,
                'color' => $selectedColor,
                'quantity' => 1,
                'price' => $product->price,
                'total_cost' => $totalCost,
            ]);
        }

        // retrieve the existing session cart first**
        if (isset($cart[$product->id . '-' . $selectedColor])) {
            $cart[$product->id . '-' . $selectedColor]['quantity'] += 1;
        } else {
            $cart[$product->id . '-' . $selectedColor] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'color' => $selectedColor,
                'image_URL' => $product->image_URL ?? '',
            ];
        }

        // update session
        $totalCost = $this->CalculateTotal($cart);
        session(['cart' => $cart, 'total_cost' => $totalCost]);

        return redirect()->route('dashboard')->with('success', 'Item added to cart!');
    }

    public function viewCart()
    {
        $cart = session('cart', []); //fetches the cart session
        $totalCost = $this->CalculateTotal($cart);

        if (auth()->check()){
            $userID = auth()->id();
            $cartItems = ItemsInCart::where('user_id', $userID)->get();

            foreach ($cartItems as $item) {
                $product = Product::find($item->product_id);
                //adding to the cart session
                $cart[$item->product_id . '-' . $item->color] = [
                    'name' => $product->name,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'color' => $item->color,
                    'imageUrl' => $product->imageUrl,
                ];
            }
            //updating the session after adding items
            session(['cart' => $cart]);
        }
        $totalCost = $this->CalculateTotal($cart); 
        session(['cart' => $cart, 'total_cost' => $totalCost]);

        //Displays the cart view
        return view('cart', compact('cart', 'totalCost'));
    }

    public function removeFromCart($productId)
    {
        $cart = session('cart', []);
        $userID = auth()->id();

        if(isset($cart[$productId]))
        { 
            unset($cart[$productId]);
            ItemsInCart::where('user_id', $userID)->where('product_id', $productId)->delete();

            $totalCost = $this->CalculateTotal($cart);
            session(['cart' => $cart, 'total_cost' => $totalCost]);
        }
        //redirection to the cart view after cleanup
        return redirect()->route('cart.index')->with('success', 'Removed successfully.');
    }

    public function deleteCart()
    {
        $userId = auth()->id();
        session()->forget(['cart', 'total_cost']); //deletes from session
        ItemsInCart::where('user_id', $userId)->delete(); //deletes from table in db
       //redirection to the cart view after cleanup
        return redirect()->route('cart.index')->with('success', 'Cart cleared.');
    }

    public function deleteExItems()
    {
        $cart = session('cart', []);
        //expirationTime has a value that shows how long can the item stay before expiring
        $expirationTime = now()->subHours(24);

        //loop that checks how long each item has been in the cart
        foreach ($cart as $cartIndex => $item)
        {
            if (isset($item['added_at']) && Carbon::parse($item['added_at'])->lt($expirationTime))
            //removes it from the session
            {unset($cart[$cartIndex]);
                //removes it from the db
                ItemsInCart::where('user_id', auth()->id())
                ->where('product_id', $item['product_id'])
                ->where('color', $item['color'])
                ->delete();
            }
        }
        //updated session after cleanup adn new cost calculated
        session(['cart'=> $cart, 'total_cost' => $this->CalculateTotal($cart)]);
       //redirection to the viewCart method after changes
        return $this->viewCart();
    }

    public function index()
    {
        //gets the cart data from the session
        $cart = session('cart', []);

        //calculate the total cost of the cart
        $totalCost = $this->CalculateTotal($cart);
        return view('cart', compact('cart', 'totalCost'));
    }

    public function updateQuantity(Request $request, $productId)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            if ($request->action === 'increase') {
                $cart[$productId]['quantity']++;
            } elseif ($request->action === 'decrease') {
                $cart[$productId]['quantity'] = max(1, $cart[$productId]['quantity'] - 1);
            }

            $totalCost = $this->CalculateTotal($cart);

            session()->put('cart', $cart);
            session()->put('totalCost', $totalCost); 
        }

        return redirect()->route('cart.index')->with('success', 'Cart updated successfully!');
    }
}
