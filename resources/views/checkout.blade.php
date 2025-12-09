@extends('layouts.app')

@section('title', 'Checkout')

@section('content')

<section class="section">
    <h2 class="section-title">Finalize Your Order</h2>

    <div class="checkout-container">
        
        <div class="checkout-form-area">
            <h3>Shipping Details</h3>
            {{-- id="checkout-form" is crucial for the minimal JS to prevent default submission and show the 'success' alert --}}
            <form id="checkout-form">
                @csrf
                <div class="form-group form-group-inline">
                    <div>
                        <label for="checkout-name" class="form-label">Full Name</label>
                        <input type="text" id="checkout-name" class="form-input" placeholder="Your name " required>
                    </div>
                    <div>
                        <label for="checkout-email" class="form-label">Email Address</label>
                        <input type="email" id="checkout-email" class="form-input" placeholder="email@example.com" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="checkout-address" class="form-label">Street Address</label>
                    <input type="text" id="checkout-address" class="form-input" placeholder="Your Address" required>
                </div>

                <div class="form-group form-group-inline">
                    <div>
                        <label for="checkout-city" class="form-label">City</label>
                        <input type="text" id="checkout-city" class="form-input" required>
                    </div>
                    <div>
                        <label for="checkout-zip" class="form-label">Zip Code</label>
                        <input type="text" id="checkout-zip" class="form-input" required>
                    </div>
                </div>
                
                <hr >

                <h3>Payment Method</h3>
                <div class="form-group">
                    <label class="form-label">Card Number</label>
                    <input type="text" class="form-input" placeholder="XXXX XXXX XXXX XXXX" required>
                </div>
                <div class="form-group form-group-inline">
                    <div>
                        <label class="form-label">Expiry Date</label>
                        <input type="text" class="form-input" placeholder="MM/YY" required>
</div>
                </div>
                
                <button type="submit" class="btn btn-primary" >Place Order</button>
            </form>
        </div>

        
        </div>
    </div>
</section>

@endsection