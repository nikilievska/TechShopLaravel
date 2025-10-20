@extends('layouts.app')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-xl font-semibold">Search Results for "{{ $query }}"</h3>

                    @if ($products->isEmpty())
                        <p>No products found.</p>
                    @else
                        <ul class="space-y-4 mt-4">
                            @foreach ($products as $product)
                                <li class="flex justify-between items-center border-b py-2">
                                    <span class="font-medium">{{ $product->name }}</span>
                                    <a href="{{ route('product.details', $product->id) }}"
                                        class="inline-block text-white py-2 px-4 rounded-lg transition duration-200 ease-in-out hover:opacity-90"
                                        style="background-color: #4f3b78;">
                                        View Product
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        .text-blue-500 {
            color: #3b82f6;
        }

        .text-blue-500:hover {
            color: #2563eb;
        }

        .border-b {
            border-bottom: 1px solid #e5e7eb;
        }

        .py-2 {
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
        }

        /* Optional custom styles for buttons */
        a {
            text-decoration: none;
        }
    </style>
@endsection