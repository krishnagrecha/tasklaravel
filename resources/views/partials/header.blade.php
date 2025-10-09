@include('partials.style')
<div style="margin-left: 200px;">
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-secondary sticky-top">
    
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
    <!-- <div class="container"> -->
       
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="{{ route('blogs.index') }}">Blogs</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('blogsauthors.index') }}">Authors</a></li>
                <!-- <li class="nav-item"><a class="nav-link" href="{{ route('videos.index') }}">Videos</a></li> -->
                <!-- <li class="nav-item"><a class="nav-link" href="{{ route('videotags') }}">Video Tags</a></li> -->
                <li class="nav-item"><a class="nav-link" href="{{ route('users.index') }}">Users</a> <li class="nav-item">
      <a href="{{ route('tags.index') }}" class="nav-link ">Tags</a>
    </li>
     <li class="nav-item">
      <a href="{{ route('works.index') }}" class="nav-link">Works</a>
    </li>
                
            </li>

                
                
            </ul>
        </div>
    </div>
</nav>

</div>