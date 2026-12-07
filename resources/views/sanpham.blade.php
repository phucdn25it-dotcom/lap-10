@extends('layout')

@section('title', $heading)

@section('content')
    <div class="features_items">
        <h2 class="title text-center">{{ $heading }}</h2>
        @include('elements.products')
    </div>
    {{ $products->links('pagination::simple-bootstrap-4') }}
@endsection
