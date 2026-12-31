@extends('layouts.master')

@section('title', 'Plan Form')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="box">
            <div class="box-body">
                <form method="POST" action="{{ $plan->exists ? route('superadmin.plans.update', $plan) : route('superadmin.plans.store') }}">
                    @csrf
                    @if($plan->exists) @method('PUT') @endif
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $plan->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Price Monthly</label>
                        <input type="number" step="0.01" name="price_monthly" class="form-control" value="{{ old('price_monthly', $plan->price_monthly) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Price Yearly</label>
                        <input type="number" step="0.01" name="price_yearly" class="form-control" value="{{ old('price_yearly', $plan->price_yearly) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Features (one per line)</label>
                        <textarea name="features" class="form-control" rows="4">{{ old('features', $plan->features) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label><input type="checkbox" name="is_free" value="1" {{ old('is_free', $plan->is_free) ? 'checked' : '' }}> Free Plan</label>
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection