<form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')

    <button class="delete-btn">Delete</button>
</form>     