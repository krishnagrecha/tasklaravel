@include('partials.header')
@include('partials.sidebar')
<div class="container mt-3" style="margin-left: 200px;">
    <div class="card shadow p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="flex-grow-1 text-center m-0">Works</h1>
            <a href="{{ route('works.create') }}" class="btn btn-success">Create New</a>
        </div>
        <table class="table table-hover text-center">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($works as $work)
                <tr>
                      <td>{{ $work->name }}</td>
                   
                   <td>
                        @if ($work->active)
                        <i class="fa-solid fa-circle-check text-success"></i>
                        @else
                        <i class="fa-solid fa-circle-xmark text-danger"></i>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('works.show', $work) }}" class="btn btn-info btn-sm">View</a>
                        <a href="{{ route('works.edit', $work) }}" class="btn btn-primary btn-sm">Edit</a>
                        
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
