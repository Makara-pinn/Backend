@extends('admin.layout')
@section('title','Products')
@section('action')
    <a class="btn" href="{{ route('admin.products.create') }}">+ Add New</a>
@endsection
@section('content')
<table>
    <thead>
        <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Status</th>
            <th style="text-align:right">Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse($products as $product)
        <tr>
            <td>
                @if($product->image_url)
                    <img class="thumb" src="{{ $product->image_url }}" alt="{{ $product->name }}">
                @else
                    <div class="thumb" style="background:var(--surface-alt);display:flex;align-items:center;justify-content:center;color:var(--text-secondary);font-size:12px">No img</div>
                @endif
            </td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->category->name ?? '-' }}</td>
            <td>₹{{ number_format($product->price, 0) }}</td>
            <td>{{ $product->stock }}</td>
            <td>
                <span style="padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;background:{{ $product->is_active ? '#e9f5f2' : '#fee2e2' }};color:{{ $product->is_active ? '#065f46' : '#991b1b' }}">
                    {{ $product->is_active ? 'Active' : 'Hidden' }}
                </span>
            </td>
            <td class="actions">
                <a class="btn muted" href="{{ route('admin.products.edit',$product) }}">Edit</a>
                <form method="post" action="{{ route('admin.products.destroy',$product) }}" style="display:inline">@csrf @method('delete')<button class="btn danger" onclick="return confirm('Delete this product?')">Delete</button></form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" style="text-align:center;color:var(--text-secondary);padding:40px">No products yet.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $products->links() }}
@endsection