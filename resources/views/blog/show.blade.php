@include('partials.header')
@include('partials.sidebar')
<div class="container mt-3" style="margin-left: 200px;">
<div class="card shadow">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Blog Details</h4>
        <a href="{{ route('blogs.index') }}" class="btn btn-secondary">Back</a>
    </div>
    <div class="card-body">
        <div class="row">
             <div class="col-md-4">
                    <img src="{{ asset($blog->image_file) }}" alt="{{ $blog->name }}" class="img-fluid rounded">
            </div>
            <div class="col-md-8">
                <h5>{{ $blog->name }}</h5>
                <p><strong>Page Title:</strong> {{ $blog->pagetitle }}</p>
                <p><strong>Page Slug:</strong> {{ $blog->pageslug }}</p>
                <p><strong>Meta Description:</strong> {{ $blog->metadesc ?: 'No description' }}</p>
                <p><strong>Author:</strong> {{ $blog->author ? $blog->author->name : 'N/A' }}</p>
                <p><strong>Status:</strong> {{ $blog->active ? 'Active' : 'Inactive' }}</p>
                <p><strong>Created:</strong> {{ $blog->created_at->format('d M Y') }}</p>
                <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-primary">Edit</a>
            </div>
            <div class="col-md-4">
               
            </div>
        </div>
    </div>
</div>
</div>
</div>
