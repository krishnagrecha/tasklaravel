@include('partials.header')
@include('partials.sidebar')
<div class="container mt-3" style="margin-left: 200px;">
    <div class="card shadow p-3">
        <h1 class="text-center mb-4">{{ $tags->name }}</h1>
        <div class="mb-3">
            <strong>Status:</strong>
            @if($tags->active)
                <span class="fa-solid fa-circle-check text-success"></span>
            @else
                <span class="fa-solid fa-circle-xmark text-danger"></span>
            @endif
        </div>
        <div class="mb-3">
            <strong>Created At:</strong> {{ $tags->created_at->format('Y-m-d H:i:s') }}
        </div>
        <div class="mb-3">
            <strong>Updated At:</strong> {{ $tags->updated_at->format('Y-m-d H:i:s') }}
        </div>
         <div class="d-grid gap-2 d-md-flex justify-content-md-start">
        <a href="{{ route('tags.index') }}" class="btn btn-secondary">Back</a>
        <a href="{{ route('tags.edit', $tags) }}" class="btn btn-primary">Edit</a>
         </div>
    </div>
</div>
