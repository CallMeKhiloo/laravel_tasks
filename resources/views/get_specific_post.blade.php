<x-layout>
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-md-8">
				<div class="card shadow-sm">
					<div class="card-body">
						<h5 class="card-title">Title: {{ $specified_post['title'] }}</h5>
						<p class="card-text"><strong>Slug:</strong> {{ $specified_post['slug'] }}</p>
						<p class="card-text"><strong>Content:</strong></p>
						<p class="card-text">{{ $specified_post['content'] }}</p>
						<p class="card-text"><strong>Author:</strong> {{ $specified_post['author']['name'] }}</p>
						<a href="{{ route('posts.index') }}" class="btn btn-secondary">Back</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</x-layout>