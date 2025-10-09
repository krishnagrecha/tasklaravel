@include('partials.header')
@include('partials.sidebar')

<div class="container mt-3" style="margin-left: 200px;">
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="text-center">Edit User</h1>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </div>
            <div class="card-body">
                <form method="post" action="{{ route('users.update', $user->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <input type="text" class="form-control" placeholder="Name" name="name" value="{{ old('name', $user->name) }}">
                    </div>

                    <div class="mb-3">
                        <input type="tel" class="form-control" placeholder="Phone Number" name="number" value="{{ old('number', $user->number) }}">
                    </div>

                    <div class="mb-3">
                        <input type="email" class="form-control" placeholder="Email" name="email" value="{{ old('email', $user->email) }}">
                    </div>

                    <div class="mb-3">
                        <label>User Image</label>
                        <input type="file" name="image_file" id="userInput" class="form-control">
                        @if($user->image_file)
                            <img src="{{ asset($user->image_file) }}" style="max-width:150px; margin-top:10px;">
                        @endif
                        <img id="userPreview" style="max-width:150px; margin-top:10px; display:none;">
                    </div>

                    <div class="mb-3">
                        <input type="password" class="form-control" placeholder="Enter Password (leave blank to keep current)" name="password">
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary btn-lg">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('userInput').onchange = evt => {
    const [file] = evt.target.files;
    if (file) {
        const preview = document.getElementById('userPreview');
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    }
};
</script>
