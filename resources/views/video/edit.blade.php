@include('partials.header')
@include('partials.sidebar')

<div class="container mt-3" style="margin-left: 200px;">
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="text-center">Edit Video</h1>
                    <a href="{{ route('videos.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </div>
            <div class="card-body">
                <form method="post" action="{{ route('videos.update', $video->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                     <div class="row mb-3">
                    <div class="col-md-6">
                       <label>Title</label>
                        <input type="text" class="form-control" name="title" value="{{ old('title', $video->title) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label>Video Tag</label>
                        <input type="text" class="form-control" name="video_tag" value="{{$video->video_tag}}" required>
                    </div>
</div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea class="form-control" name="description">{{ old('description', $video->description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label>Thumbnail</label>
                        <input type="file" name="thumbnail" class="form-control" accept="image/*">
                        @if($video->thumbnail)
                            <img src="{{ asset('storage/' . $video->thumbnail) }}" style="max-width:150px; margin-top:10px;">
                        @endif
                    </div>

                  
                    <div class="mb-3">
                    <label class="form-label">Status</label><br>
                    <input type="radio" name="active" value="1" {{ $video->active ? 'checked' : '' }}> Active
                    <input type="radio" name="active" value="0" {{ !$video->active ? 'checked' : '' }}> Inactive
                </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary btn-lg">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
