@extends('layout')

@section('title', 'Đặt lại mật khẩu')

@section('content')
    <h1>Đặt lại mật khẩu</h1>
    <form method="post" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="form-group"><label for="email">Email</label>
            <input class="form-control" id="email" name="email" type="email" value="{{ old('email', is_string(request('email')) ? request('email') : '') }}" required>
        </div>
        @include('pages.new-password-fields')
        <button type="submit" class="btn btn-primary">Lưu mật khẩu</button>
    </form>
@endsection
