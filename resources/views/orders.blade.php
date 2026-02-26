<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/order.css') }}">
    <title>Document</title>
</head>
<body>
        {{-- <h1>{{Auth::user()->name}}</h1> --}}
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



    <div class="main">
        <div class="card">
        @foreach($user_orders as $order)
        
        <p>Order ID: {{$order->id}}</p>
        <p>Status: {{$order->status}}</p>
        <p>Total Amount :${{$order->total_price}}
        <p>Order Placed: {{ $order->created_at->format('F d Y') }}<p>
            <form action="{{route('order_cancel')}}" method="POST">
            @csrf
            <input type="hidden" name="id" value={{$order->id}}>
            <button class="cancel-btn">Cancel Order</button>

            </form>
        @endforeach
        </div>
    </div>
    <script src="{{ asset('js/dashboard.js') }}"></script>
</body>
</html>