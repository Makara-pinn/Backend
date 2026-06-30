@extends('admin.layout')
@section('title', $order->order_number)
@section('content')
<div class="card">
    <p><strong>Customer:</strong> {{ $order->customer_name }} ({{ $order->customer_email }})</p>
    <p><strong>Phone:</strong> {{ $order->customer_phone ?: '-' }}</p>
    <p><strong>Address:</strong> {{ $order->shipping_address }}</p>
    <form method="post" action="{{ route('admin.orders.update',$order) }}">@csrf @method('patch')<label>Status<select name="status"><option @selected($order->status==='pending')>pending</option><option @selected($order->status==='completed')>completed</option><option @selected($order->status==='cancelled')>cancelled</option></select></label><button class="btn">Update</button></form>
</div>
<table><thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Total</th></tr></thead><tbody>
@foreach($order->items as $item)<tr><td>{{ $item->product_name }}</td><td>${{ number_format($item->price,2) }}</td><td>{{ $item->quantity }}</td><td>${{ number_format($item->total,2) }}</td></tr>@endforeach
</tbody></table>
<div class="card"><strong>Total:</strong> ${{ number_format($order->total,2) }}</div>
@endsection
