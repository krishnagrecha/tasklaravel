@include('partials.header')
@include('partials.sidebar')
<div class="container mt-3" style="margin-left: 200px;">
    <div class="card shadow p-3">
        <h1 class="text-center mb-4">Create Tag</h1>
        <form action="{{ route('tags.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="active" class="form-label">Active</label>
                <select class="form-control" id="active" name="active">
                    <option value="1">Yes</option>
                    <option value="0">No</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Create</button>
            <a href="{{ route('tags.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
