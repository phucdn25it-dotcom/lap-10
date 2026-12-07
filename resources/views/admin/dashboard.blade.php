@extends('admin_layout')

@section('admin_content')
    <h1>Tổng quan</h1>
    <p>Chào mừng {{ auth('admin')->user()->admin_name }} đến với trang quản trị.</p>
@endsection
