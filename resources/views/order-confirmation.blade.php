@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-center align-items-center" style="height: 100vh; background-color: #e5e5e5;">
        <div class="card" style="max-width: 500px; width: 100%; box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1); background-color: #ffffff;">
            <div class="card-body">
                <h2 class="font-semibold text-xl text-center text-gray-800 mb-4">
                    {{ __('Order Confirmation') }}
                </h2>
                
                <p class="text-center text-gray-700">You have successfully placed your order!</p>
                <p class="text-center text-gray-700">Your order number is: <strong>{{ $orderNumber }}</strong></p>
                
                <div class="mt-4 text-center">
                    <h4><strong>Total Cost: ${{ number_format(session('totalCost', 0), 2) }}</strong></h4>
                </div>
            </div>
        </div>
    </div>
@endsection