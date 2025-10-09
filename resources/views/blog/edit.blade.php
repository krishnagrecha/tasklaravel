@include('partials.header')
@include('partials.sidebar')
<div class="container mt-3" style="margin-left: 200px;">
    <div class="card shadow">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Edit Blog Post</h4>
            <a href="{{ route('blogs.index') }}" class="btn btn-secondary">Back</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('blogs.update', $blog->id) }} " enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $blog->name }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Page Slug</label>
                        <input type="text" name="pageslug" class="form-control" value="{{ $blog->pageslug }}">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Page Title</label>
                        <input type="text" name="pagetitle" class="form-control" value="{{ $blog->pagetitle }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Author</label>
                        <select name="blog_author_id" class="form-select" required>
                            <option value="">Select Author</option>
                            @foreach($authors as $author)
                            <option value="{{ $author->id }}" {{ $blog->blog_author_id == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Meta Description</label>
                    <textarea name="metadesc" class="form-control" rows="3">{{ $blog->metadesc }}</textarea>
                </div>
                <div class="mb-3">
                <label class="form-label">Image File</label>
                <input type="file" id="image_file" name="image_file" class="form-control" >
                  <img id="imgPreview" style="max-width:150px; margin-top:10px; display:none;">
            </div>
                <div class="mb-3">
                    <label class="form-label">Status</label><br>
                    <input type="radio" name="active" value="1" {{ $blog->active ? 'checked' : '' }}> Active
                    <input type="radio" name="active" value="0" {{ !$blog->active ? 'checked' : '' }}> Inactive
                </div>
                <button type="submit" class="btn btn-success">Update</button>
            </form>
        </div>
    </div>
</div>