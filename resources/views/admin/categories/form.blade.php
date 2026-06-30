@extends('admin.layout')
@section('title', $category->exists ? 'Edit Category' : 'Create Category')
@section('content')
<form class="card" method="post" action="{{ $category->exists ? route('admin.categories.update',$category) : route('admin.categories.store') }}">
    @csrf @if($category->exists) @method('put') @endif
    <label>Name<input name="name" value="{{ old('name',$category->name) }}" required></label>
    <label>Slug<input name="slug" value="{{ old('slug',$category->slug) }}"></label>
    <label>Description<textarea name="description" rows="4">{{ old('description',$category->description) }}</textarea></label>
    <button class="btn">Save</button>
</form>
@endsection
