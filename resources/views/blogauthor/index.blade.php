@include ('partials.header')
@include('partials.sidebar')
<div class="container mt-3" style="margin-left: 200px;">
    <div class="card shadow p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="flex-grow-1 text-center m-0">Authors</h1>
            <a href="{{ route('blogsauthors.create') }}" class="btn btn-success">Create New</a>
        </div>
        <table class="table table-hover text-center">
            <thead>
                <tr>
                    <th>Pic</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Action</th>

                </tr>
            </thead>
            <tbody>
                @foreach($authors as $author)
                <tr>
                    <td><img src='{{$author->image_file}}' alt="Thumbnail" style="height:70px; object-fit:cover"></td>
                    <td>{{ $author->name }}</td>
                    <td>{{ $author->email }}</td>
                    <td>
                        @if ($author->active)
                        <i class="fa-solid fa-circle-check text-success"></i>
                        @else
                        <i class="fa-solid fa-circle-xmark text-danger"></i>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('blogsauthors.show', $author->id) }}" class="btn btn-info btn-sm">View</a>
                        <a href="{{ route('blogsauthors.edit', $author->id) }}" class="btn btn-primary btn-sm">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-start mt-4">
        <div class="pagination-sm-wrapper">
            {{ $authors->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
</div>