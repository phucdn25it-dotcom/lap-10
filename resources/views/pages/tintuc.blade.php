@extends('layout')

@section('title', 'Tin tức')

@section('content')
    <h2 class="title text-center">Tin tức</h2>
    @forelse ($posts as $post)
        <article>
            <h3>{{ $post->title }}</h3>
            <p><strong>{{ $post->description }}</strong></p>
            <p>{!! nl2br(e($post->content)) !!}</p>
        </article>
    @empty
        <p>Chưa có tin tức.</p>
    @endforelse
    {{ $posts->links('pagination::simple-bootstrap-4') }}
@endsection
