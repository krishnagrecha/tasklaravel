@include('partials.header')
@include('partials.sidebar')

<div class="container mt-3" style="margin-left: 200px;"> 

    <div class="card shadow p-3" style="margin-bottom:15px">
       <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="flex-grow-1 text-center m-0">Videos</h1>
        <a href="{{ route('videos.create') }}" class="btn btn-success">Create New</a>
        &nbsp;
   <!-- <a href="dashboard.php" class="btn btn-secondary">Back</a> -->
        <!-- <a href="logout.php" class="btn btn-danger">Logout</a> -->
    </div>

        <table class="table table-hover text-center">
        <thead>
            <tr>
                <th>Video</th>
                <th>Name</th>
                <th>Video Tag</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($videos as $video)
            <tr>
                <td><img src="{{ $video->image_file }}" alt="thumnbnail" style="height:70px; object-fit:cover" ></td>
                <td>{{ $video->title }}</td>
                <td>    
                    {{$video->video_tag}}
                </td>
                <td>
                        @if ($video->active)
                        <i class="fa-solid fa-circle-check text-success"></i>
                        @else
                        <i class="fa-solid fa-circle-xmark text-danger"></i>
                        @endif
                    </td>
                <td>
                    <a href="{{ route('videos.show', $video->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('videos.edit', $video->id) }}" class="btn btn-primary btn-sm">Edit</a>
                
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>





    
