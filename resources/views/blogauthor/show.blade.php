@include('partials.header')
@include('partials.sidebar')
<div class="container mt-3" style="margin-left: 200px;">
    <div class="card shadow">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Author Details</h4>
            <a href="{{ route('blogsauthors.index') }}" class="btn btn-secondary">Back</a>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <img src="{{ asset($author->image_file) }}" alt="{{ $author->name }}" class="img-fluid rounded">
            </div>
                <div class="col-md-8">
                    <h5>{{ $author->name }}</h5>
                    <p><strong>Description:</strong> {{ $author->description ?: 'No description' }}</p>
                    <p><strong>Status:</strong> {{ $author->active ? 'Active' : 'Inactive' }}</p>
                    <p><strong>Created:</strong> {{ $author->created_at->format('d M Y') }}</p>
                    <a href="{{ route('blogsauthors.edit', $author->id) }}" class="btn btn-primary">Edit</a>
                </div>
            </div>
        </div>
    </div>
</div>
</div>