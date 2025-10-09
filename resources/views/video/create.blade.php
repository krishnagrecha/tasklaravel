@include('partials.header')
@include('partials.sidebar')

<div class="container mt-3" style="margin-left: 200px;">
<div class="card shadow">        
            <div class="card-header d-flex justify-content-between align-items-center">
                
                    <h4 class="text-center">Create Video</h3>
                    <a href="{{ route('videos.index') }}" class="btn btn-secondary">Back</a>
                
            </div>
            <div class="card-body">
                <form method="post" action="{{ route('videos.store') }}" enctype="multipart/form-data">
                    @csrf
                    
                   <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Title</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="col-md-6">
                        <label>Video Tag</label>
                        <input type="text" class="form-control" name="video_tag" required>
                    </div>

                    <div class="mb-3">
                        <label>Description</label>
                        <textarea class="form-control" name="description">{{ old('description') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label>Video</label>
                        <input type="file" name="video_file" class="form-control" id="video_file" >
                    </div>
                    <div class="mb-3">
                        <label>Thumbnail</label>
                        <input type="file" name="image_file" class="form-control" id="image_file" >
                         <img id="imgPreview" style="max-width:150px; margin-top:10px; display:none;">
                    </div>

                   <div class="mb-3">
                <label class="form-label">Status</label><br>
                <input type="radio" name="active" value="1" checked> Active
                <input type="radio" name="active" value="0"> Inactive
            </div>
                   <div class="mb-3">
                    <button type="submit" class="btn btn-success">Create</button>
                </div>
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