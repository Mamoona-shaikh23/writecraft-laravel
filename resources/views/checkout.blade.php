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
                
                <button type="submit" class="btn btn-primary" id="place-order-btn">Place Order</button>
            </form>
            <div id="checkout-success" style="display:none; margin-top:1rem;" class="alert alert-success">Order placed successfully!</div>
            <script>
                document.addEventListener('DOMContentLoaded', function(){
                    const form = document.getElementById('checkout-form');
                    const btn = document.getElementById('place-order-btn');
                    const successBox = document.getElementById('checkout-success');

                    form.addEventListener('submit', function(e){
                        e.preventDefault();
                        btn.disabled = true;
                        btn.textContent = 'Placing order...';

                        const data = new FormData(form);
                        // Add CSRF token (meta or hidden input)
                        const token = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : document.querySelector('input[name="_token"]').value;

                        fetch('{{ route('checkout.process') }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': token,
                                'Accept': 'application/json'
                            },
                            body: data
                        }).then(r => r.json())
                        .then(json => {
                            if (json && json.status === 'success') {
                                successBox.style.display = 'block';
                                successBox.textContent = json.message || 'Order placed successfully!';
                                // Optionally redirect after short delay
                                setTimeout(() => { window.location = '{{ route('home') }}'; }, 1500);
                            } else {
                                alert('There was a problem placing your order.');
                                btn.disabled = false;
                                btn.textContent = 'Place Order';
                            }
                        }).catch(err => {
                            console.error(err);
                            alert('Server error, try again.');
                            btn.disabled = false;
                            btn.textContent = 'Place Order';
                        });
                    });
                });
            </script>
        </div>

        
        </div>
    </div>
</section>

@endsection