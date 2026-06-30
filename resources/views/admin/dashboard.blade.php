@extends('admin.layout')
@section('title','Dashboard')
@section('content')
<div class="grid">
    <div class="card" style="text-align:center">
        <div class="page-head">Categories</div>
        <div class="stat">{{ $categoryCount }}</div>
    </div>
    <div class="card" style="text-align:center">
        <div class="page-head">Products</div>
        <div class="stat">{{ $productCount }}</div>
    </div>
    <div class="card" style="text-align:center">
        <div class="page-head">Orders</div>
        <div class="stat">{{ $orderCount }}</div>
    </div>
    <div class="card" style="text-align:center">
        <div class="page-head">Users</div>
        <div class="stat">{{ $userCount }}</div>
    </div>
    <div class="card" style="text-align:center">
        <div class="page-head">Revenue</div>
        <div class="stat">₹{{ number_format($revenue, 0) }}</div>
    </div>
</div>
<div class="card">
    <h2 style="margin-top:0;font-size:20px;color:var(--text);font-weight:700">Recent Orders</h2>
    <table>
        <thead>
            <tr>
                <th>Order</th>
                <th>Customer</th>
                <th>Status</th>
                <th>Total</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
        @forelse($recentOrders as $order)
            <tr>
                <td><a href="{{ route('admin.orders.show',$order) }}">{{ $order->order_number }}</a></td>
                <td>{{ $order->customer_name }}</td>
                <td>
                    <span style="padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;
                        @if($order->status === 'pending') background:#fef2f2; color:#dc2626;
                        @elseif($order->status === 'processing') background:#eff6ff; color:#1e40af;
                        @elseif($order->status === 'completed') background:#e9f5f2; color:#065f46;
                        @else background:#f3f0ef; color:#6b6967; @endif">
                        {{ ucfirst($order->status) }}
                    </span>
                </td>
                <td>₹{{ number_format($order->total, 0) }}</td>
                <td>{{ $order->created_at->format('M d, Y') }}</td>
            </tr>
        @empty
            <tr><td colspan="5" style="text-align:center;color:var(--text-secondary);padding:40px">No orders yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection