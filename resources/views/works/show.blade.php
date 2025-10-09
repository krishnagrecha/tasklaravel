@include('partials.header')
@include('partials.sidebar')
<div class="container mt-3" style="margin-left: 200px;">
    <div class="card shadow p-3">
        <h1 class="text-center mb-4">{{ $work->title }}</h1>
        <div class="mb-3">
            <strong>Description:</strong>
            <p>{{ $work->description }}</p>
        </div>
        <div class="mb-3">
            <strong>Status:</strong>
            @if($work->active)
                <span class="badge bg-success">Active</span>
            @else
                <span class="badge bg-danger">Inactive</span>
            @endif
        </div>
        <div class="mb-3">
            <strong>Tags:</strong>
            @foreach($work->tags as $tag)
                <span class="badge bg-secondary">{{ $tag->name }}</span>
            @endforeach
        </div>
        <div class="mb-3">
            <strong>Created At:</strong> {{ $work->created_at->format('Y-m-d H:i:s') }}
        </div>
        <div class="mb-3">
            <strong>Updated At:</strong> {{ $work->updated_at->format('Y-m-d H:i:s') }}
        </div>
         <div class="d-grid gap-2 d-md-flex justify-content-md-start">
        <a href="{{ route('works.index') }}" class="btn btn-secondary">Back</a>
        <a href="{{ route('works.edit', $work) }}" class="btn btn-primary">Edit</a>
         </div>
    </div>
</div>
