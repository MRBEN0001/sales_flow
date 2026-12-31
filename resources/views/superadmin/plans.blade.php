@extends('layouts.master')

@section('title', 'Plans')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <a href="{{ route('superadmin.plans.create') }}" class="btn btn-primary btn-sm mb-2">Add Plan</a>
        <div class="box">
            <div class="box-body table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Monthly</th>
                            <th>Yearly</th>
                            <th>Free</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($plans as $plan)
                        <tr>
                            <td>{{ $plan->name }}</td>
                            <td>{{ $plan->price_monthly }}</td>
                            <td>{{ $plan->price_yearly }}</td>
                            <td>{{ $plan->is_free ? 'Yes' : 'No' }}</td>
                            <td>
                                <a href="{{ route('superadmin.plans.edit', $plan) }}" class="btn btn-warning btn-xs">Edit</a>
                                <form action="{{ route('superadmin.plans.destroy', $plan) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-xs">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection