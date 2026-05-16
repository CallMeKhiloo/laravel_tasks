<x-layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h1 class="h3 mb-4">Edit Post</h1>

                        <form action="{{ route('posts.update', $post['id']) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" class="form-control" id="title" name="title" required value="{{ $post['title'] }}">
                                @error('title')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="content" class="form-label">Content</label>
                                <textarea class="form-control" id="content" name="content" rows="5" required>{{ $post['content'] }}</textarea>
                                @error('content')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="author" class="form-label">Post Creator</label>
                                @error('author_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                                <select class="form-control" id="author" name="author_id" required>
                                    @foreach($users as $user)
                                        <option value="{{ $user['id'] }}" {{ $post['author_id'] == $user['id'] ? 'selected' : '' }}>
                                            {{ $user['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success">Update Post</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>