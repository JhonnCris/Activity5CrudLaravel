@extends('layouts.app')

@section('content')

<h1>Create Post</h1>

<form action="{{ route('posts.store') }}" method="POST">
@csrf

<label>Title</label>
<input type="text" name="title">

<br><br>

<label>Body</label>
<textarea name="body"></textarea>

<br><br>

<button type="submit">Save Post</button>

</form>

@endsection