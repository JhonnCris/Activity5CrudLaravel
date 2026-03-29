@extends('layouts.app')

@section('content')

<h1>Blog Posts</h1>

<br>

<a href="{{ route('posts.create') }}">Create New Post</a>

<br><br>

@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif

@foreach($posts as $post)

<div class="post">

<h3>{{ $post->title }}</h3>

<p>{{ $post->body }}</p>

<a href="{{ route('posts.show', $post->id) }}">View</a>

<a href="{{ route('posts.edit', $post->id) }}">Edit</a>

<form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')

    <button class="delete-btn">Delete</button>
</form>

</div>

@endforeach

@endsection
