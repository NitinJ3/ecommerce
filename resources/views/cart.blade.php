<!DOCTYPE html>
<html>
<head>
    <title>Product</title>

<link rel="stylesheet" href="{{ asset('css/cart.css') }}">
</head>
<body>
<div class="navbar">
        <div class="logo">
            <p class="main_logo">Ecommerce</p>
        </div>

        <!-- Search Bar -->
        <form class="search-form" action="{{route('filter')}}" method="GET">
            <input type="text" name="custom" placeholder="Search products..." />
            <button type="submit">Search</button>
        </form>

        <div class="nav-actions">
            <!-- Cart image placeholder -->
            <a href="{{ route('cart') }}">
                <img src="{{ asset('images/shopping_cart.png') }}" alt="Cart" class="cart-icon" />
            </a>

            {{-- Order History --}}
            <form action="{{ route('user.order_history') }}" method="GET" style="display:inline;">
                
                <button type="submit" class="order_btn">Orders</button>
            </form>

            <!-- Logout button -->
            <form action="{{ route('user.logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </div>

{{-- to display product added to cart --}}
     @if(session('success'))
     <div class="success_msg" id="success_msg">
        {{ session('success') }}
    </div>
    @endif   

<div class="cart-view">

@foreach($cartRows as $cart)
    
    <div class="product-card">
        <img src="{{ asset('images/product' . $cart->product->id .'_1'. '.jpg') }}" alt="{{ $cart->product->name }}" />
        <p>{{ $cart->product->name }}</p>
        <p>Quantity: {{ $cart->quantity }}</p>
        <p>Price: ${{ $cart->product->price }}</p>

        <!-- Remove from cart -->
        <form action="{{ route('editcart', $cart->product->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="delete-product">Remove</button>
        </form>

        <!-- Place order -->
        
    </div>
    @endforeach
    @if(count($cartRows)>0)
    <div class="place-order-div">
    <form action="{{ route('placeorder') }}" method="POST"> 
            @csrf 
            <input type="hidden" name="cartRows" value="{{ json_encode($cartRows) }}">     
            <button type="submit" class="place-order">Place Order</button>
        </form>
    </div>
   
   
    @else
    <div class="Empty_Cart">
    <p>No Products added</p>
    </div>
    @endif
</div>



<script src="{{ asset('js/dashboard.js') }}"></script>
</body>
</html>
