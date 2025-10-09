@include('partials.header')
@include('partials.sidebar')

<div class="container mt-3" style="margin-left: 200px;"> 

    <div class="card shadow p-3" style="margin-bottom:15px">
       <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="flex-grow-1 text-center m-0">Users</h1>
        <a href="{{ route('users.create') }}" class="btn btn-success">Create New</a>
        &nbsp;
   <!-- <a href="dashboard.php" class="btn btn-secondary">Back</a> -->
        <!-- <a href="logout.php" class="btn btn-danger">Logout</a> -->
    </div>

        <table class="table table-hover text-center">
        <thead>
            <tr>
                
                <th>Name</th>
                <th>Number</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->number }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    <a href="{{ route('users.show', $user->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-primary btn-sm">Edit</a>
                    
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>





    
