<form action="{{ route('posts.update', $post) }}" method="POST">
    @csrf @method('PUT')
    <input type="text" name="title" value="{{ old('title', $post->title) }}">
    <textarea name="body">{{ old('body', $post->body) }}</textarea>
    <button type="submit">Update</button>
</form>