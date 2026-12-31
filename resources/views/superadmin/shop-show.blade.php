@extends('layouts.master')

@section('title', 'Shop Detail')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">{{ $shop->name }}</h3>
            </div>
            <div class="box-body">
                <table class="table table-bordered">
                    <tr><th>ID</th><td>{{ $shop->id }}</td></tr>
                    <tr><th>Name</th><td>{{ $shop->name }}</td></tr>
                    <tr><th>Plan</th><td>{{ $shop->plan }}</td></tr>
                    <tr><th>Plan End</th><td>{{ $shop->plan_ends_at }}</td></tr>
                    <tr><th>Created At</th><td>{{ $shop->created_at }}</td></tr>
                    <tr><th>Updated At</th><td>{{ $shop->updated_at }}</td></tr>
                    <tr><th>Users Count</th><td>{{ $shop->users->count() }}</td></tr>
                </table>

                <h4>Users</h4>
                <table class="table table-bordered">
                    <thead><tr><th>Name</th><th>Email</th><th>Level</th></tr></thead>
                    <tbody>
                        @foreach($shop->users as $u)
                        <tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->level }}</td></tr>
                        @endforeach
                    </tbody>
                </table>

                <hr>
                <h4>Change Plan</h4>
                <form method="POST" action="{{ route('superadmin.shops.update', $shop) }}">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label>Plan</label>
                        <select name="plan" class="form-control">
                            @foreach(['free','pro','enterprise'] as $p)
                                <option value="{{ $p }}" {{ $shop->plan === $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Trial Ends At</label>
                        <input type="date" name="plan_ends_at" class="form-control" value="{{ $shop->plan_ends_at ? \Carbon\Carbon::parse($shop->plan_ends_at)->format('Y-m-d') : '' }}">
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="{{ route('superadmin.shops.login', $shop) }}" class="btn btn-success">Login as Shop Admin</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection