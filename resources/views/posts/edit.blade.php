@extends('layouts.app')

@section('content')

<h1>Edit Post</h1>

<form action="{{ route('posts.update', $post->id) }}" method="POST">

@csrf
@method('PUT')

<label>Title</label>
<input type="text" name="title" value="{{ $post->title }}">

<br><br>

<label>Body</label>
<textarea name="body">{{ $post->body }}</textarea>

<br><br>

<button type="submit">Update Post</button>

</form>

@endsection