@include('partials.header')
@include('partials.sidebar')

<div class="container mt-3" style="margin-left: 200px;">
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="text-center">Video Details</h1>
                    <a href="{{ route('videos.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                    <img src="{{ asset($video->image_file) }}" alt="{{ $video->title }}" class="img-fluid rounded">
            </div>
                    <div class="col-md-8">
                        <h5>Title: {{ $video->title }}</h5>
                        <!-- <h5>Video Thumbnail:
                        <img src="{{ asset($video->image_file) }}" alt="thumnbnail" style="height:70px; object-fit:cover" ></h5> -->
                        <h5>Description: {{ $video->description }}</h5>
                        <h5>Active: {{ $video->active ? 'Yes' : 'No' }}</h5>
                       
                    
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
