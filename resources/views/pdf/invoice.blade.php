<h1>Invoice #{{ $order->id }}</h1>
<p>User: {{ $order->user->name }}</p>
<p>Total: ${{ $order->total_price }}</p>
<p>Products:</p>
<ul>
@foreach($order->product_ids as $pid)
    <li>Product ID: {{ $pid }}</li>
@endforeach
</ul>