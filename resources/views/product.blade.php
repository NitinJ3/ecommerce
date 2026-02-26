<!DOCTYPE html>
<html>
<head>
    <title>Product</title>

<link rel="stylesheet" href="{{ asset('css/product.css') }}">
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

<div class="product_view">
    <h2>{{ $product->name }}</h2>

    <!-- Left: Image Gallery -->
    <div class="image_gallery">
        <!-- Main Image -->
        <img id="mainImage" src="{{ asset($product_image->paths[0]) }}" class="main_image">

        <!-- Thumbnails -->
        <div class="thumbnails">
            @foreach($product_image->paths as $path)
                <img  src="{{ asset($path) }}" class="thumb_image">
            @endforeach
        </div>
    </div>

    <!-- Right: Product Details -->
    <div class="product_details">
        <p>{{ $product->description }}</p>
        <p class="price">Price: ${{ $product->price }}</p>

        <form action="{{ route('addToCart', ['product'=>$product]) }}" method="POST">
            @csrf
             
            <input type="number" name="quantity" min="1" value="1" required>
            <button type="submit">Add to Cart</button>
        </form>
    </div>
</div>








<script src="{{ asset('js/dashboard.js') }}"></script>
</body>
</html>
