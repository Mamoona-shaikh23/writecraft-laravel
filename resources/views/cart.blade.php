{{-- resources/views/cart/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<section class="section cart-section">
    <h2 class="section-title">Your Shopping Cart</h2>

    <div class="container">
        <div class="row">

            <div class="col-md-8">
                @if(empty($cartItems) || count($cartItems) === 0)
                    <div class="alert alert-info">Your cart is empty.</div>
                @else
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                        @foreach($cartItems as $id => $item)
                            <tr>
                                <td>{{ $item['name'] }}</td>

                                <td>${{ number_format($item['price'], 2) }}</td>

                                {{-- ✅ Quantity Input --}}
                                <td>
                                    <form action="{{ route('cart.update') }}" method="POST" class="d-inline-flex">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $id }}">
                                        
                                        <input type="number" 
                                               name="quantity" 
                                               value="{{ $item['quantity'] }}" 
                                               min="1"
                                               class="form-control form-control-sm text-center"
                                               style="width: 80px;"
                                               onchange="this.form.submit()">
                                    </form>
                                </td>

                                {{-- ✅ Subtotal --}}
                                <td class="fw-bold">
                                    ${{ number_format($item['price'] * $item['quantity'], 2) }}
                                </td>

                                {{-- ✅ Remove --}}
                                <td>
                                    <form action="{{ route('cart.remove') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $id }}">
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

           

                        <a href="{{ route('checkout.index') }}" class="btn btn-success w-100">
                            Proceed to Checkout <i class="fas fa-arrow-right ms-2"></i>
                        </a>

</div>

        </div>
    </div>

</section>
@endsection
