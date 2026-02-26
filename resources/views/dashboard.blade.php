<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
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
    @foreach($products as $product)
        <div class="product_card">
            
            <img src="{{ asset('images/product' . $product->id .'_1'. '.jpg') }}" alt="{{ $product->name }}" />
            <p>{{ $product->name }}</p>
            <p>Price: ${{ $product->price }}</p>

            <form action="{{ route('product', $product->id) }}" method="GET" style="display:inline;">
                <button type="submit" class="view_product">Buy</button>
            </form>
        </div>
    @endforeach
</div>
<!-- Page Loader -->
{{-- <div class="pagination_links">
    {{ $products->links('pagination::simple-default') }}
</div> --}}

<script src="{{ asset('js/dashboard.js') }}"></script>
</body>
</html>