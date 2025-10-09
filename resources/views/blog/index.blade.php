@include('partials.header')
@include('partials.sidebar')

<div class="container mt-3" style="margin-left: 200px;">
    <div class="card shadow p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="flex-grow-1 text-center m-0">Blogs</h1>
            <a href="{{ route('blogs.create') }}" class="btn btn-success">Create New</a>
        </div>

        <table class="table table-hover text-center">
            <thead>
                <tr>
                    <th>Thumbnail</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($blogs as $blog)
                <tr>
                    <td><img src='{{$blog->image_file}}' alt="Thumbnail" style="height:70px; object-fit:cover"></td>
                    <td>{{ $blog->pagetitle }}</td>
                    <td>{{ $blog->author ? $blog->author->name : 'No Author' }}</td>
                    <td>
                        @if ($blog->active)
                        <i class="fa-solid fa-circle-check text-success"></i>
                        @else
                        <i class="fa-solid fa-circle-xmark text-danger"></i>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('blogs.show', $blog->id) }}" class="btn btn-info btn-sm">View</a>
                        <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-primary btn-sm">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
    <div class="d-flex justify-content-start mt-4">
        <div class="pagination-sm-wrapper">
            {{ $blogs->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>