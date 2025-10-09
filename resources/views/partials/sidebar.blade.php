@include('partials.style')
<div class="d-flex flex-column bg-dark" style="width: 200px; height: 100vh; position: fixed; top: 0; left: 0;">
  <ul class="nav nav-pills flex-column">
    <li class="nav-item">
      <a href="{{ route('blogs.index') }}" class="nav-link py-3 text-white hover:text-warning fw-bold">Laravel Project</a>
    </li>
    <li class="nav-item">
      <a href="{{ route('blogs.index') }}" class="nav-link py-3 text-white hover:text-warning">Blogs</a>
    </li>
    <li class="nav-item">
      <a href="{{ route('blogsauthors.index') }}" class="nav-link py-3 text-white hover:text-warning">Authors</a>
    </li>
     <li class="nav-item">
      <a href="{{ route('tags.index') }}" class="nav-link py-3 text-white hover:text-warning">Tags</a>
    </li>
     <li class="nav-item">
      <a href="{{ route('works.index') }}" class="nav-link py-3 text-white hover:text-warning">Works</a>
    </li>
    <!-- <li class="nav-item">
      <a href="{{ route('videos.index') }}" class="nav-link py-3 text-white hover:text-warning">Video</a>
    </li> -->
    <!-- <li class="nav-item">
      <a href="{{ route('videotags') }}" class="nav-link py-3 text-white">Video tags</a>
    </li> -->
    <li class="nav-item">
      <a href="{{ route('users.index') }}" class="nav-link py-3 text-white hover:text-warning">Users</a>
    </li>
  </ul>
</div>
