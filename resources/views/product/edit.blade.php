@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
<div class="container-fluid py-5" style="background-color: #e5e5e5; min-height: 100vh;">
    <div class="d-flex justify-content-center">
        <div class="card shadow-lg p-5 rounded-4" style="max-width: 900px; width: 100%; background-color: white;">
            <h2 class="font-semibold text-5xl text-center text-gray-800 leading-tight mb-6">
                {{ __('Edit Product Details') }}
            </h2>

            <form id="productForm" action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row mb-4">
                    <div class="col-12 col-md-4 text-center">
                        <img src="{{ asset('storage/' . $product->image_URL) }}" 
                            alt="Product Image"
                            class="img-fluid rounded mb-3"
                        >
                        <div class="mb-3">
                            <label for="image" class="form-label text-gray-700">Update Image</label>
                            <input type="file" class="form-control py-3 px-4 rounded-lg border-2 border-gray-300 focus:ring-2 focus:ring-purple-500" id="image" name="image">
                            <div id="imageError" class="invalid-feedback">Image is required.</div>
                        </div>
                    </div>

                    <div class="col-12 col-md-8">
                        <div class="mb-4">
                            <label for="name" class="form-label text-gray-700">Product Name</label>
                            <input type="text" class="form-control py-3 px-4 rounded-lg border-2 border-gray-300 focus:ring-2 focus:ring-purple-500" id="name" name="name" value="{{ old('name', $product->name) }}" required>
                            <div id="nameError" class="invalid-feedback">Product name is required.</div>
                        </div>

                        <div class="mb-4">
                            <label for="price" class="form-label text-gray-700">Price</label>
                            <input type="number" step="0.01" class="form-control py-3 px-4 rounded-lg border-2 border-gray-300 focus:ring-2 focus:ring-purple-500" id="price" name="price" value="{{ old('price', $product->price) }}" required>
                            <div id="priceError" class="invalid-feedback">Price is required.</div>
                        </div>

                        <div class="mb-4">
                            <label for="category_id" class="form-label text-gray-700">Category</label>
                            <select class="form-select py-3 px-4 rounded-lg border-2 border-gray-300 focus:ring-2 focus:ring-purple-500" id="category_id" name="category_id" required>
                                @foreach($category as $cat)
                                    <option value="{{ $cat->id }}" {{ $cat->id == $product->category_id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label text-gray-700">Description</label>
                            <textarea class="form-control py-3 px-4 rounded-lg border-2 border-gray-300 focus:ring-2 focus:ring-purple-500" id="description" name="description" rows="4" required>{{ old('description', $product->description) }}</textarea>
                            <div id="descriptionError" class="invalid-feedback">Description is required.</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column align-items-start mt-4">
                    <div class="d-flex justify-content-end mb-2 gap-3">
                        <button type="submit" class="btn py-3 px-6 rounded-lg text-white" 
                            style="background-color: #4f3b78;" id="saveButton" disabled>
                            Save Changes
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn py-3 px-6 rounded-lg text-white" 
                            style="background-color: #6c757d;">
                            Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById('productForm');
    const saveButton = document.getElementById('saveButton');

    function checkFormValidity() {
        let isValid = true;
        const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
        inputs.forEach(input => {
            if (!input.value) {
                isValid = false;
                input.classList.add('is-invalid');
            } else {
                input.classList.remove('is-invalid');
            }
        });
        saveButton.disabled = !isValid;
    }

    form.querySelectorAll('input[required], textarea[required], select[required]').forEach(input => {
        input.addEventListener('input', checkFormValidity);
    });

    checkFormValidity();
});
</script>

@endsection
