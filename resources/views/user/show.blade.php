@include('partials.header')
@include('partials.sidebar')

<div class="container mt-3" style="margin-left: 200px;">
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="text-center">User Details</h1>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </div>
           <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                        <img src="{{ asset($user->image_file) }}" alt="{{ $user->name }}" class="img-fluid rounded">
                    </div>
                    <div class="col-md-6">
                        <h5>{{ $user->name }}</h5>
                        <p>
                        <h5>Phone Number: {{ $user->number }}</h5>
                        </p>
                        <p>
                        <h5>Email: {{ $user->email }}</h5>
                        </p>
                        @if($user->pic)
                        <h5>Image:</h5>
                        <img src="{{ asset('storage/' . $user->pic) }}" style="max-width:200px;">
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>