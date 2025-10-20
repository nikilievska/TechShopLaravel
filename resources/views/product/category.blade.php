@extends('layouts.app')

@section('content')
<div class="py-10">
    <div class="max-w-7xl mx-auto grid grid-cols-4 gap-6">
        <!-- Products Grid -->
        <div class="col-span-3">
            @if ($products->isEmpty())
                <div class="text-center bg-yellow-100 text-yellow-800 p-4 rounded-lg">
                    No products found.
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                        <img 
                            src="{{ asset('storage/' . $product->image_URL) ?? 'https://via.placeholder.com/300' }}" 
                            class="w-full h-48 object-cover" 
                            alt="{{ $product->name }}">

                            <div class="p-4">
                                <h5 class="text-lg font-semibold">{{ $product->name }}</h5>
                                <p class="text-sm text-gray-600">{{ $product->description }}</p>
                                <p class="text-gray-800 font-bold mt-2">${{ number_format($product->price, 2) }}</p>

                                <div class="mt-4">
                                    @if(auth()->user()->role === 'user')
                                        <a href="{{ route('product.details', $product->id) }}" class="inline-block bg-blue-500 text-white px-4 py-2 rounded-md text-sm">View Product</a>

                                        <!-- Add to Cart Form -->
                                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="inline-block ml-2" onsubmit="return showCartSuccess(event)">
                                            @csrf
                                            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-md text-sm">Add to Cart</button>
                                        </form>
                                    @endif

                                    @if(auth()->user()->role === 'admin')
                                        <div class="mt-4 flex space-x-2">
                                            <button type="button" class="bg-red-500 text-white px-4 py-2 rounded-md text-sm" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $product->id }}">
                                                Delete
                                            </button>
                                            <a href="{{ route('product.edit', $product->id) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-md text-sm">Edit</a>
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
</div>

<!-- Cart Success Message -->
<div class="modal fade" id="cartSuccessModal" tabindex="-1" aria-labelledby="cartSuccessModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cartSuccessModalLabel">Success</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Product successfully added to your cart!
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    function showCartSuccess(event) {
        event.preventDefault();
        var myModal = new bootstrap.Modal(document.getElementById('cartSuccessModal'));
        myModal.show();
        event.target.submit();
    }
</script>

@endsection
