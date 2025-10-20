@extends('layouts.app')

@section('content')
    <div class="container-fluid" style="background-color:#e5e5e5; min-height: 100vh; padding: 20px;">
        @if(empty($cart) || count($cart) === 0)
            <div class="d-flex flex-column align-items-center animate-fadeIn">
                <!-- Shopping Cart Icon with Animation -->
                <img src="{{ asset('images/emptycart.png') }}" alt="Empty Cart" 
                     class="mb-3 animate-bounce" style="width: 150px;">
                
                <h2 class="mb-3">Your Cart is <span class="text-danger">Empty!</span></h2>
                <p class="text-muted">Must add items to the cart before you proceed to checkout.</p>

                <!-- Centered Button Below Text -->
                <div class="mt-4">
                    <a href="{{ route('dashboard') }}" class="btn" style="background-color: #ff4081; color: white; padding: 12px 24px; text-align: center;">
                        Return to Shop
                    </a>
                </div>
            </div>
        @else
            <h2 class="mb-4 text-center">Your Shopping Cart</h2>
            
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            
            <div class="row">
                <!-- Products Section -->
                <div class="col-md-8">
                    <div class="row">
                        @foreach($cart as $key => $item)
                            <div class="col-12 mb-4">
                                <div class="card shadow-sm position-relative animate-slideIn" style="height: 200px; width: 800px; margin-left: 150px">
                                    <div class="row g-0 h-100">
                                        <!-- Product Image -->
                                        <div class="col-md-4 d-flex align-items-center" style="max-width: 180px; height: 100%;">
                                            <img src="{{ asset('storage/' . $item['image_URL']) }}" 
                                                 class="rounded-start w-100 h-100" 
                                                 style="object-fit: cover; border-radius: 8px;" 
                                                 alt="Product Image">
                                        </div>
                                        <!-- Product Details -->
                                        <div class="col-md-8">
                                            <div class="card-body d-flex flex-column justify-content-between h-100">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <h5 class="card-title">{{ $item['name'] }}</h5>
                                                        <p class="card-text"><strong>Color:</strong> {{ ucfirst($item['color']) }}</p>
                                                        <p class="card-text"><strong>Price:</strong> ${{ number_format($item['price'], 2) }}</p>
                                                    </div>
                                                    <div class="d-flex flex-column align-items-end">
                                                        <form action="{{ route('cart.update', $key) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('patch')
                                                            <button type="submit" name="action" value="decrease" class="btn btn-sm btn-outline-secondary">-</button>
                                                            <span class="mx-2">{{ $item['quantity'] }}</span>
                                                            <button type="submit" name="action" value="increase" class="btn btn-sm btn-outline-secondary">+</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Remove Button (Bottom Right Corner) -->
                                    <form action="{{ route('cart.remove', $key) }}" method="POST" class="position-absolute" style="bottom: 10px; right: 10px;">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-sm btn-danger">🗑️</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Order Summary Section -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Order Summary</h4>
                            <p class="card-text"><strong>Total Cost:</strong> ${{ number_format($totalCost, 2) }}</p>
                            <a href="{{ route('checkout') }}" class="btn w-100 mt-2" style="background-color: #ff4081; color: white; font-size: 16px;">
                            Checkout
                        </a>
                        <form action="{{ route('cart.clear') }}" method="POST" class="mt-3">
                            @csrf
                            <button type="submit" class="btn mt-2" style="background-color: black; color: white; font-size: 16px; display: inline-block; width: 100%;">
                                Clear Cart
                            </button>
                        </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Animations -->
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fadeIn {
            animation: fadeIn 1.2s ease-in-out;
        }

        .animate-bounce {
            animation: bounce 1.5s infinite;
        }

        .animate-slideIn {
            animation: slideIn 0.8s ease-in-out;
        }
    </style>
@endsection
