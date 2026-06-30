@extends('admin.layout')
@section('title','Categories')
@section('action')
    <a class="btn" href="{{ route('admin.categories.create') }}">+ Add New</a>
@endsection
@section('content')
<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Slug</th>
            <th>Description</th>
            <th style="text-align:right">Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse($categories as $category)
        <tr>
            <td>{{ $category->name }}</td>
            <td><span style="background:var(--surface-alt);padding:4px 8px;border-radius:8px;font-size:12px">{{ $category->slug }}</span></td>
            <td>{{ Str::limit($category->description, 50) ?: '-' }}</td>
            <td class="actions">
                <a class="btn muted" href="{{ route('admin.categories.edit',$category) }}">Edit</a>
                <form method="post" action="{{ route('admin.categories.destroy',$category) }}" style="display:inline">@csrf @method('delete')<button class="btn danger" onclick="return confirm('Delete this category?')">Delete</button></form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" style="text-align:center;color:var(--text-secondary);padding:40px">No categories yet.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $categories->links() }}
@endsection