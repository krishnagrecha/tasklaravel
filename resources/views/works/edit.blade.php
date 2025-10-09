@include('partials.header')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
    .select2-container {
        width: 100% !important;
    }
</style>

@include('partials.sidebar')

<div class="container mt-3" style="margin-left: 200px;">
    <div class="card shadow p-3">
        <h1 class="text-center mb-4">Edit Work</h1>
        <form action="{{ route('works.update', $work) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="name" class="form-label">Title</label>
                <input type="text" class="form-control" id="name" name="name" 
                       value="{{ old('name', $work->name) }}" required>
            </div>
            
            <div class="mb-3">
                <label for="active" class="form-label">Active</label>
                <select class="form-control" id="active" name="active">
                    <option value="1" {{ old('active', $work->active) == 1 ? 'selected' : '' }}>Yes</option>
                    <option value="0" {{ old('active', $work->active) == 0 ? 'selected' : '' }}>No</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="tags" class="form-label">Tags</label>
                <select class="form-control jSelectbox" id="tags" name="tags[]" multiple>
                    @php
                        // Get current tags attached to this work for pre-selection
                        $currentTags = $work->tags->pluck('id')->toArray();
                    @endphp
                    @foreach($tags as $tag)
                        <option value="{{ $tag->id }}" 
                            {{ in_array($tag->id, old('tags', $currentTags)) ? 'selected' : '' }}>
                            {{ $tag->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('works.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // Initializes Select2 on the element with class 'jSelectbox'
        $('.jSelectbox').select2({
            placeholder: "",
            allowClear: true
        });
    });
</script>
