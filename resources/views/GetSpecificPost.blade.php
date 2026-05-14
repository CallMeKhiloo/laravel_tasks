<x-layout>
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-md-8">
				<div class="card shadow-sm">
					<div class="card-body">
						<h5 class="card-title">Title: {{ isset($post['title']) ? $post['title'] : (isset($post->title) ? $post->title : '') }}</h5>
						<p class="card-text"><strong>Content:</strong></p>
						<p class="card-text">{{ isset($post['content']) ? $post['content'] : (isset($post->content) ? $post->content : '') }}</p>
						<a href="{{ route('posts.index') }}" class="btn btn-secondary">Back</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</x-layout>