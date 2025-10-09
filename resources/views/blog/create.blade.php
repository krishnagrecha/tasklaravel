@include('partials.header')
@include('partials.sidebar')
<div class="container mt-3" style="margin-left: 200px;">
<div class="card shadow">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Create Blog Post</h4>
        <a href="{{ route('blogs.index') }}" class="btn btn-secondary">Back</a>
    </div>
    <div class="card-body">
        <form method="POST"  action="{{ route('blogs.store') }} " enctype="multipart/form-data">
           @csrf 

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Page Slug</label>
                    <input type="text" name="pageslug" class="form-control">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Page Title</label>
                    <input type="text" name="pagetitle" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Author</label>
                    <select name="blog_author_id" class="form-select" required>
                        <option value="">Select Author</option>
                        @foreach($authors as $author)
                        <option value="{{ $author->id }}">{{ $author->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Meta Description</label>
                <textarea name="metadesc" class="form-control" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Image File</label>
                <input type="file" id="image_file" name="image_file" class="form-control" required>
                  <img id="imgPreview" style="max-width:150px; margin-top:10px; display:none;">
            </div>
            <div class="mb-3">
                <label class="form-label">Status</label><br>
                <input type="radio" name="active" value="1" checked> Active
                <input type="radio" name="active" value="0"> Inactive
            </div>
            <button type="submit" class="btn btn-success">Create</button>
        </form>
    </div>
</div>
</div>

<script>
document.getElementById('image_file').onchange = evt => {
  const [file] = evt.target.files
  if (file) {
    const preview = document.getElementById('imgPreview')
    preview.src = URL.createObjectURL(file)
    preview.style.display = 'block'
  }
}
</script>
