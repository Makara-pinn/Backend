@extends('admin.layout')
@section('title', $product->exists ? 'Edit Product' : 'Create Product')
@section('content')
<form class="card" method="post" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update',$product) : route('admin.products.store') }}">
    @csrf @if($product->exists) @method('put') @endif
    <label>Category<select name="category_id" required>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id',$product->category_id)==$category->id)>{{ $category->name }}</option>@endforeach</select></label>
    <label>Name<input name="name" value="{{ old('name',$product->name) }}" required></label>
    <label>Slug<input name="slug" value="{{ old('slug',$product->slug) }}"></label>
    <label>Description<textarea name="description" rows="5">{{ old('description',$product->description) }}</textarea></label>
    <label>Price<input name="price" type="number" step="0.01" min="0" value="{{ old('price',$product->price) }}" required></label>
    <label>Stock<input name="stock" type="number" min="0" value="{{ old('stock',$product->stock ?? 0) }}" required></label>
    <label>Image<input name="image" type="file" accept="image/*"></label>
    <label><input style="width:auto" name="is_active" type="checkbox" value="1" @checked(old('is_active',$product->is_active))> Active</label>
    <button class="btn">Save</button>
</form>
@endsection
