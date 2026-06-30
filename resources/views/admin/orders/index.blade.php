@extends('admin.layout')
@section('title','Orders')
@section('content')
<table><thead><tr><th>Order</th><th>Customer</th><th>Status</th><th>Total</th><th>Date</th><th></th></tr></thead><tbody>
@foreach($orders as $order)
<tr><td>{{ $order->order_number }}</td><td>{{ $order->customer_name }}<br>{{ $order->customer_email }}</td><td>{{ $order->status }}</td><td>${{ number_format($order->total,2) }}</td><td>{{ $order->created_at->format('Y-m-d H:i') }}</td><td><a class="btn muted" href="{{ route('admin.orders.show',$order) }}">View</a></td></tr>
@endforeach
</tbody></table>{{ $orders->links() }}
@endsection
