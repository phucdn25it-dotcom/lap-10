@extends('layout')

@section('title', 'Đơn hàng #'.$order->id)

@section('content')
    <h1>Đơn hàng #{{ $order->id }}</h1>
    @include('elements.order-detail')
    <a class="btn btn-default" href="{{ route('customer.orders') }}">Lịch sử đơn hàng</a>
@endsection
