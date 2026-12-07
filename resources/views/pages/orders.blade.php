@extends('layout')

@section('title', 'Đơn hàng của tôi')

@section('content')
    <h1>Đơn hàng của tôi</h1>
    @include('elements.order-list', ['detailsRoute' => 'customer.orders.show'])
@endsection
