@extends('layouts.master')
@section('content')
<div class="container">
    <h2>Shops</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Plan</th>
                <th>Plan End</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($shops as $shop)
            <tr>
                <td><a href="{{ route('superadmin.shops.show', $shop) }}">{{ $shop->name }}</a></td>
                <td>{{ $shop->plan }}</td>
                <td>{{ $shop->plan_ends_at }}</td>
                <td>
                    <a href="{{ route('superadmin.shops.login', $shop) }}" class="btn btn-primary">Login</a>
                    <form action="{{ route('superadmin.shops.destroy', $shop) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this shop?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection