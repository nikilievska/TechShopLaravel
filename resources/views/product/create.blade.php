@extends('layouts.app')

@section('title', 'Create Product')

@section('content')
<div class="container-fluid py-5" style="background-color: #e5e5e5; min-height: 100vh;">
    <div class="d-flex justify-content-center">
        <div class="card shadow-lg p-5 rounded-4" style="max-width: 900px; width: 100%; background-color: white;">
            <h2 class="font-semibold text-5xl text-center text-gray-800 leading-tight mb-6">
                {{ __('Create Product') }}
            </h2>

            <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row mb-4">
                    <div class="col-12 col-md-6">
                        <label for="name" class="form-label text-gray-700">Product Name</label>
                        <input type="text" class="form-control py-3 px-4 rounded-lg border-2 border-gray-300 focus:ring-2 focus:ring-purple-500" id="name" name="name" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="brand" class="form-label text-gray-700">Brand</label>
                        <input type="text" class="form-control py-3 px-4 rounded-lg border-2 border-gray-300 focus:ring-2 focus:ring-purple-500" id="brand" name="brand" required>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-12 col-md-6">
                        <label for="price" class="form-label text-gray-700">Price</label>
                        <input type="number" step="0.01" class="form-control py-3 px-4 rounded-lg border-2 border-gray-300 focus:ring-2 focus:ring-purple-500" id="price" name="price" required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="description" class="form-label text-gray-700">Description</label>
                        <textarea class="form-control py-3 px-4 rounded-lg border-2 border-gray-300 focus:ring-2 focus:ring-purple-500" id="description" name="description" rows="4" required></textarea>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-12 col-md-6">
                        <label for="category_id" class="form-label text-gray-700">Category</label>
                        <select class="form-select py-3 px-4 rounded-lg border-2 border-gray-300 focus:ring-2 focus:ring-purple-500" id="categories_id" name="categories_id" required>
                            <option value="">Select a Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="image" class="form-label text-gray-700">Product Image</label>
                        <input type="file" class="form-control py-3 px-4 rounded-lg border-2 border-gray-300 focus:ring-2 focus:ring-purple-500" id="image" name="image" required>
                    </div>
                </div>

                <div class="text-center mb-4">
                    <button type="submit" class="btn py-3 px-6 rounded-lg text-white" style="background-color: #4f3b78;">
                        Create
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

<style>
    /* Ensure the container takes full width and has some padding */
    .container-fluid {
        background-color: #e5e5e5;
    }

    /* Card is centered */
    .card {
        max-width: 900px;
        width: 100%;
        margin-top: 50px;
    }

    /* Hover effects for buttons and form fields */
    .form-control:focus, .form-select:focus {
        border-color: #4f3b78;
        box-shadow: 0 0 10px rgba(79, 59, 120, 0.3);
    }

    .btn:hover {
        background-color: #3c2c5e;
    }

    /* Widen the form fields */
    .form-control, .form-select {
        width: 100%;
        max-width: 100%;
        padding: 0.8rem;
    }

    /* Center the card and ensure proper alignment */
    .card {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    /* Responsive design for the form fields */
    @media (max-width: 768px) {
        .col-md-6 {
            margin-bottom: 20px;
        }
    }
</style>
