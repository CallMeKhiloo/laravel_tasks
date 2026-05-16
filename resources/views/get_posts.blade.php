<x-layout>
    <div class="container mt-5">
        <div class="row mb-4">
            <div class="col-md-12">
                <h1 class="display-4">Posts</h1>
                <hr>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Title</th>
                                <th>Slug</th>
                                <th>Posted By</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($posts as $post)
                                <tr>
                                    <td>
                                        <strong>{{ $post['title'] }}</strong>
                                    </td>
                                    <td>{{ $post['slug'] }}</td>
                                    <td>{{ $post['author']['name'] }}</td>
                                    <td>{{ $post['created_at']->toFormattedDateString() }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="/posts/{{ $post['id'] }}" class="btn btn-sm btn-info" title="View">
                                                <i class="bi bi-eye"></i> View
                                            </a>
                                            <a href="/posts/{{ $post['id'] }}/edit" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <form action="{{route('posts.destroy', $post['id'])}}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Delete"
                                                    onclick ="return confirm('Are you sure you want to delete this post?');">
                                                    <i class="bi bi-trash"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        No posts available
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center mt-4 ">
                    {{ $posts->links() }}
                </div>
            </div>
        </div>
    </div>
</x-layout>