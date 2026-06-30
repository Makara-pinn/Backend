@extends('admin.layout')
@section('title','Users')
@section('content')
<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Joined</th>
        </tr>
    </thead>
    <tbody>
    @forelse($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->phone ?: '-' }}</td>
            <td>{{ $user->created_at->format('M d, Y') }}</td>
        </tr>
    @empty
        <tr><td colspan="4" style="text-align:center;color:var(--text-secondary);padding:40px">No users found.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $users->links() }}
@endsection