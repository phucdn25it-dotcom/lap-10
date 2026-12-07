@extends('admin_layout')

@section('admin_content')
    <h1>Gửi email</h1>
    @include('elements.feedback')
    <form method="post" action="{{ route('admin.mail.send') }}">
        @csrf
        @foreach (range(0, 2) as $index)
            <div class="form-group"><label for="recipient-{{ $index }}">Người nhận {{ $index + 1 }}</label>
                <input class="form-control" id="recipient-{{ $index }}" name="recipients[]" type="email" value="{{ old('recipients.'.$index) }}" @required($index === 0)>
            </div>
        @endforeach
        <div class="form-group"><label for="subject">Tiêu đề</label>
            <input class="form-control" id="subject" name="subject" value="{{ old('subject') }}" maxlength="150" required>
        </div>
        <div class="form-group"><label for="message">Nội dung</label>
            <textarea class="form-control" id="message" name="message" rows="6" maxlength="5000" required>{{ old('message') }}</textarea>
        </div>
        <button class="btn btn-primary" type="submit">Gửi email</button>
    </form>
@endsection
