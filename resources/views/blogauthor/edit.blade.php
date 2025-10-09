@include('partials.header')
@include('partials.sidebar')
<div class="container mt-3" style="margin-left: 200px;">
    <div class="card shadow">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Edit Author</h4>
            <a href="{{ route('blogsauthors.index') }}" class="btn btn-secondary">Back</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('blogsauthors.update', $author->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $author->name }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="text" name="email" class="form-control" value="{{ $author->email }}"required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3 " >{{ $author->description }}</textarea>
                </div>
                <div class="mb-3"><label class="form-label">Status</label><br>
                        <input type="radio" name="active" value="1" {{ $author->active ? 'checked' : '' }}> Active
                        <input type="radio" name="active" value="0" {{ !$author->active ? 'checked' : '' }}> Inactive
</div>
                        <div class="mb-3">
                    <label class="form-label">Image File</label>
                    <input type="file" id="image_file" name="image_file" class="form-control">
                    <img id="imgPreview" style="max-width:150px; margin-top:10px; display:none;">
                </div>

                <button type="submit" class="btn btn-success">Update</button>
            </form>
        </div>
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