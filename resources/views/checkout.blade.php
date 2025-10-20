@extends('layouts.app')

@section('content')
<div class="container-fluid" style="background-color: #e5e5e5; min-height: 100vh; display: flex; justify-content: center; align-items: center;">
    <div class="row justify-content-center">
        <div class="col-md-16">  <!-- Adjusted the column size to make the card even wider -->
            <div class="bg-white p-3 rounded-lg shadow-sm mt-5 d-flex flex-column justify-content-center align-items-center" style="position: relative; overflow: hidden; min-height: 400px; width: 100%; max-width: 600px;"> <!-- Increased max-width -->
                <h2 class="font-semibold text-xl text-center text-gray-800 mb-4">
                    {{ __('Checkout') }}
                </h2>

                {{-- Alert Message --}}
                @if (session('success'))
                    <div class="mb-4 p-3 bg-success text-white rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 p-3 bg-danger text-white rounded">
                        {{ session('error') }}
                    </div>
                @endif

                <h3 class="text-lg font-semibold text-center mb-5 text-gray-800">How would you like to pay?</h3>

                <form action="{{ route('processOrder') }}" method="POST" onsubmit="return validatePaymentForm()" class="space-y-4 w-100">
                    @csrf

                    <!-- Center the radio buttons -->
                    <div class="d-flex justify-content-center mb-3">
                        <div class="form-check form-check-inline">
                            <input type="radio" name="payment_method" value="person"
                                class="form-check-input" onclick="togglePaymentForm('person')" required>
                            <label class="form-check-label text-gray-700">Pay on Delivery</label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input type="radio" name="payment_method" value="card"
                                class="form-check-input" onclick="togglePaymentForm('card')" required>
                            <label class="form-check-label text-gray-700">Pay by Card</label>
                        </div>
                    </div>

                    <!-- Center the Card Payment Form and Pay on Delivery Form -->
                    <div class="d-flex justify-content-center">
                        <!-- Card Payment Form -->
                        <div id="cardForm" class="space-y-3 bg-light p-4 rounded-md transition-all duration-300 ease-in-out opacity-0 scale-95" style="display: none; width: 100%; max-width: 500px;"> <!-- Increased max-width -->
                            <h4 class="text-md font-medium text-gray-700">Card Information</h4>

                            <div class="form-group">
                                <label for="cardNumber" class="form-label">Card Number</label>
                                <input type="text" id="cardNumber" name="card_number" class="form-control" placeholder="1234 5678 9123 4567" oninput="checkCardForm()">
                                @error('card_number')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="cardName" class="form-label">Name on Card</label>
                                <input type="text" id="cardName" name="card_name" class="form-control" placeholder="John Doe" oninput="checkCardForm()">
                                @error('card_name')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="expiryDate" class="form-label">Expiry Date (MM/YY)</label>
                                        <input type="text" id="expiryDate" name="expiry_date" class="form-control" placeholder="MM/YY" oninput="checkCardForm()">
                                        @error('expiry_date')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="cvv" class="form-label">CVV</label>
                                        <input type="text" id="cvv" name="cvv" class="form-control" placeholder="123" oninput="checkCardForm()">
                                        @error('cvv')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pay on Delivery -->
                        <div id="personForm" class="bg-light p-4 rounded-md text-gray-700 transition-all duration-300 ease-in-out opacity-0 scale-95" style="display: none; width: 100%; max-width: 500px;"> <!-- Increased max-width -->
                            <h4 class="font-medium mb-2">Payment Method</h4>
                            <p>You have selected to pay on delivery. No additional information is required.</p>
                        </div>
                    </div>

                    <button type="submit" id="proceedButton" class="btn" style="background-color: #ff4081; color: white; width: 100%;" disabled>
                        Proceed
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Toggle between Pay on Delivery and Card Payment Forms
    function togglePaymentForm(paymentMethod) {
        const cardForm = document.getElementById('cardForm');
        const personForm = document.getElementById('personForm');
        const proceedButton = document.getElementById('proceedButton');
        const cardContainer = document.querySelector('.bg-white');

        // Reset the card size on switching forms
        cardContainer.style.transition = "min-height 0.3s ease";
        if (paymentMethod === 'card') {
            cardForm.style.display = 'block';
            setTimeout(() => {
                cardForm.classList.remove('opacity-0', 'scale-95');
                cardForm.classList.add('opacity-100', 'scale-100');
            }, 10);

            personForm.classList.remove('opacity-100', 'scale-100');
            personForm.classList.add('opacity-0', 'scale-95');
            setTimeout(() => personForm.style.display = 'none', 300);

            proceedButton.disabled = true;
            cardContainer.style.minHeight = "500px";  // Adjust this height based on card form content
        } else if (paymentMethod === 'person') {
            personForm.style.display = 'block';
            setTimeout(() => {
                personForm.classList.remove('opacity-0', 'scale-95');
                personForm.classList.add('opacity-100', 'scale-100');
            }, 10);

            cardForm.classList.remove('opacity-100', 'scale-100');
            cardForm.classList.add('opacity-0', 'scale-95');
            setTimeout(() => cardForm.style.display = 'none', 300);

            proceedButton.disabled = false;
            cardContainer.style.minHeight = "350px";  // Adjust this height based on the delivery form content
        }
    }

    // Check if all card details are valid to enable Proceed button
    function checkCardForm() {
        const cardNumber = document.getElementById('cardNumber').value;
        const cardName = document.getElementById('cardName').value;
        const expiryDate = document.getElementById('expiryDate').value;
        const cvv = document.getElementById('cvv').value;
        const proceedButton = document.getElementById('proceedButton');

        const cardNumberPattern = /^[0-9]{16}$/;
        const expiryDatePattern = /^(0[1-9]|1[0-2])\/[0-9]{2}$/;
        const cvvPattern = /^[0-9]{3}$/;
        const cardNamePattern = /^[A-Za-z ]+$/;

        if (
            cardNumberPattern.test(cardNumber) &&
            expiryDatePattern.test(expiryDate) &&
            cvvPattern.test(cvv) &&
            cardNamePattern.test(cardName)
        ) {
            proceedButton.disabled = false;
        } else {
            proceedButton.disabled = true;
        }
    }

    // Validate the payment form before submission
    function validatePaymentForm() {
        const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
        if (!paymentMethod) {
            alert('Please select a payment method.');
            return false;
        }

        if (paymentMethod.value === 'card') {
            const cardNumber = document.getElementById('cardNumber').value;
            const cardName = document.getElementById('cardName').value;
            const expiryDate = document.getElementById('expiryDate').value;
            const cvv = document.getElementById('cvv').value;

            const cardNumberPattern = /^[0-9]{16}$/;
            if (!cardNumberPattern.test(cardNumber)) {
                alert('Please enter a valid 16-digit card number.');
                return false;
            }

            const expiryDatePattern = /^(0[1-9]|1[0-2])\/[0-9]{2}$/;
            if (!expiryDatePattern.test(expiryDate)) {
                alert('Please enter a valid expiry date (MM/YY).');
                return false;
            }

            const cvvPattern = /^[0-9]{3}$/;
            if (!cvvPattern.test(cvv)) {
                alert('Please enter a valid 3-digit CVV.');
                return false;
            }

            const cardNamePattern = /^[A-Za-z ]+$/;
            if (!cardNamePattern.test(cardName)) {
                alert('Please enter a valid name on card.');
                return false;
            }
        }
        return true;
    }
</script>
@endsection
