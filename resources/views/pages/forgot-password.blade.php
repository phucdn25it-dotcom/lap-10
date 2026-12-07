@extends('layout')

@section('title', 'Quên mật khẩu')

@section('content')
    <h1>Quên mật khẩu</h1>
    <form method="post" action="{{ route('password.email') }}">
        @csrf
        <div class="form-group"><label for="email">Email tài khoản</label>
            <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" required>
        </div>
        <button class="btn btn-primary" type="submit">Gửi liên kết đặt lại</button>
    </form>
@endsection
