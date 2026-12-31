@extends('layouts.master')

@section('title', 'Super Admin')

@section('content')
<div class="row">
    <div class="col-lg-4 col-md-6 col-sm-12">
        <div class="small-box bg-brand">
            <div class="inner">
                <h3>{{ \App\Models\Shop::count() }}</h3>
                <p>Total Shops</p>
            </div>
            <div class="icon">
                <i class="fa fa-building"></i>
            </div>
            <a href="{{ route('superadmin.shops') }}" class="small-box-footer">View <i class="fa fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>
@endsection