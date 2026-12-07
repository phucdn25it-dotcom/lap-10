@extends('layout')

@section('title', 'Trang chủ')

@section('content')
    <div class="features_items">
        <h2 class="title text-center">Sản phẩm mới nhất</h2>
        @include('elements.products')
    </div>
@endsection
