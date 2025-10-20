@extends('layouts.app')

@section('content')
<div class="w-full min-h-screen py-5" style="background-color: #e5e5e5;">
    <div class="container">
        <div class="card shadow p-4">
            <div class="row align-items-center">
                <div class="col-md-5 text-center">
                    <img
                        src="{{ asset('storage/' . $product->image_URL) ?? 'https://via.placeholder.com/300' }}"
                        alt="Product"
                        class="img-fluid rounded"
                    >
                </div>
                <div class="col-md-7">
                    <h3 class="mt-2">{{ $product->name }}</h3>
                    <h4 class="text-primary">${{ number_format($product->price, 2) }}</h4>

                    <div class="mt-4">
                        <h5 class="text-muted">Description</h5>
                        <p>{{ $product->description }}</p>
                    </div>
                    
                    <div class="mt-4">
                        <a href="{{ route('dashboard') }}" class="btn" style="background-color: #4f3b78; color: white;">Back to Products</a>
                    </div>
                    
                    
                    <div class="mt-4">
                    <form action="{{ route('cart.add', ['product' => $product->id]) }}" method="POST">
                        @csrf
                        <label for="color">Color:</label>
                        <select name="color" id="color" class="form-control">
                            <option value="red">Red</option>
                            <option value="blue">Pink</option>
                            <option value="blue">Blue</option>
                            <option value="black">Black</option>
                        </select>

                        <button type="submit" class="btn mt-3" style="background-color: #4f3b78; color: white;">Add to Cart</button>
                    </form>

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection