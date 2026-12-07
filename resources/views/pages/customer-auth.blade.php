@extends('layout')

@section('title', 'Tài khoản khách hàng')

@section('content')
    <div class="row">
        <section class="col-sm-6">
            <h1>Đăng nhập</h1>
            <form method="post" action="{{ route('customer.authenticate') }}">
                @csrf
                <div class="form-group"><label for="login-email">Email</label>
                    <input class="form-control" id="login-email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required>
                </div>
                <div class="form-group"><label for="login-password">Mật khẩu</label>
                    <input class="form-control" id="login-password" type="password" name="password" autocomplete="current-password" required>
                </div>
                <div class="checkbox"><label><input type="checkbox" name="remember" value="1"> Ghi nhớ đăng nhập</label></div>
                <button type="submit" class="btn btn-primary">Đăng nhập</button>
                <a href="{{ route('password.request') }}">Quên mật khẩu?</a>
            </form>
        </section>
        <section class="col-sm-6">
            <h2>Đăng ký</h2>
            @if ($errors->registration->any())
                <ul class="alert alert-danger">@foreach ($errors->registration->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            @endif
            <form method="post" action="{{ route('customer.register') }}">
                @csrf
                @foreach (['name' => ['Họ tên', 'text'], 'email' => ['Email', 'email'], 'phone' => ['Điện thoại', 'tel'], 'password' => ['Mật khẩu', 'password'], 'password_confirmation' => ['Nhập lại mật khẩu', 'password']] as $field => [$label, $type])
                    <div class="form-group">
                        <label for="register-{{ $field }}">{{ $label }}</label>
                        <input class="form-control" id="register-{{ $field }}" type="{{ $type }}" name="{{ $field }}"
                            @if ($type === 'password') autocomplete="new-password" minlength="8" maxlength="72" @else value="{{ old($field) }}" @endif required>
                    </div>
                @endforeach
                <button type="submit" class="btn btn-primary">Tạo tài khoản</button>
            </form>
        </section>
    </div>
@endsection
