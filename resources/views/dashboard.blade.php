@extends('layouts.app')

@section('content')
    <div class="position-relative text-center text-white bg-dark" style="height: 100vh; background: url('{{ asset('images/background.jpg') }}') center/cover no-repeat;">
        <div class="overlay position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50"></div>
        <div class="container position-relative d-flex flex-column justify-content-center align-items-center h-100">
            <h1 class="display-3 fw-bold mb-3 animate-fadeIn">Welcome to Our Store</h1>
            <p class="lead fs-4 animate-fadeIn">Discover amazing products at unbeatable prices.</p>
            
            <div class="mt-5">
                <a href="#product-listing" class="btn btn-lg px-5 py-3 animate-bounce scroll-to" style="background-color: #4f3b78; color: white;">
                    Start Shopping
                </a>
            </div>
        </div>
    </div>

    <!-- Product Listing Section -->
    <div id="product-listing" style="background-color: #e5e5e5; min-height: 100vh;">
        <div class="container py-5">
            <h3 class="text-center mb-4 display-6" style="color: #212121">Product Listing</h3>

            @if(auth()->check() && auth()->user()->role === 'admin')
                <div class="text-center mb-4">
                    <a href="{{ route('product.create') }}" class="btn btn-primary" style="background-color: #4f3b78; border-color: #4f3b78;">
                        Add New Product
                    </a>
                </div>
            @endif

            <!-- Display Success Message -->
            @if(session('success'))
                <div class="alert alert-success text-center py-4">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($allProducts->isEmpty())
                <div class="alert alert-warning text-center py-4">
                    <span>No products available at the moment.</span>
                </div>
            @else
                <div class="row g-4">
                    @foreach ($allProducts as $product)
                        <div class="col-md-6 col-lg-4 col-xl-3">
                            <div class="card shadow-sm">
                                <img src="{{ asset('storage/' . $product->image_URL) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 300px; object-fit: cover;">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $product->name }}</h5>
                                    <p class="card-text text-muted">{{ \Str::limit($product->description, 100, '...') }}</p>
                                    <p class="fw-bold">${{ number_format($product->price, 2) }}</p>
                                </div>
                                <div class="card-footer text-center">
                                    <a href="{{ route('product.details', $product->id) }}" class="btn w-100" style="background-color: #4f3b78; color: white;">View Product</a>
                                    @if(auth()->check() && auth()->user()->role === 'admin')
                                        <div class="d-flex justify-content-between mt-2">
                                            <a href="{{ route('product.edit', $product->id) }}" class="btn w-100 me-1 py-2" style="background-color: #dcb5ff; color: black;">Edit</a>
                                            <form action="{{ route('product.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger w-100 ms-1 py-2">Delete</button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
    <!-- Smooth Scrolling Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelector('.scroll-to').addEventListener("click", function(event) {
                event.preventDefault();
                document.querySelector("#product-listing").scrollIntoView({ behavior: "smooth" });
            });
        });
    </script>

    <!-- Animations -->
    <style>
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .animate-fadeIn { animation: fadeIn 1.5s ease-in-out; }
        .animate-bounce { animation: bounce 1.5s infinite; }
    </style>
@endsection
