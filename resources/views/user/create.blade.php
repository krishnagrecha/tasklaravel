@include('partials.header')
@include('partials.sidebar')
<div class="container mt-3" style="margin-left: 200px;">
    <div class="card shadow">
        <div class="card-header d-flex justify-content-between align-items-center">

            <h1 class="text-center">Create Account</h1>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Back</a>

        </div>
        <div class="card-body">
            <form method="post" action="{{ route('users.store') }}" enctype="multipart/form-data">
@csrf
                <div class="mb-3">
                    <input type="text" class="form-control" placeholder="Name" name="name" required>

                </div>

                <div class="mb-3">
                    <input type="tel" pattern="[0-9]{10}"
                        class="form-control" placeholder="Phone Number" name="number" required>

                </div>

                <div class="mb-3">
                    <input type="email" class="form-control" placeholder="Email" name="email" required>

                </div>
                <div class="mb-3">
                    <label>User Image</label>
                    <input type="file" name="image_file" id="userInput" class="form-control" required>
                    <img id="userPreview" style="max-width:150px; margin-top:10px; display:none;">
                </div>

                <div class="mb-3">
                    <input type="password" class="form-control" placeholder="Enter Password" name="password">

                </div>

                <div class="mb-3">
                    <button type="submit" class="btn btn-success">Create</button>
                </div>
            </form>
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