<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .navbar { background-color: #1a1a2e; }
        .navbar-brand, .nav-link { color: #fff !important; }
        .navbar-brand { color: #e94560 !important; font-weight: bold; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .card:hover { transform: translateY(-8px); }
        .card-img-top { height: 200px; object-fit: cover; border-radius: 12px 12px 0 0; }
        .instructor { color: #e94560; font-weight: 600; font-size: 0.9rem; }
        .btn-enroll { background-color: #e94560; color: white; border: none; border-radius: 8px; padding: 8px 20px; width: 100%; font-weight: 600; }
        .btn-enroll:hover { background-color: #1a1a2e; color: white; }
        h2 { color: #1a1a2e; font-weight: bold; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg mb-4">
    <div class="container">
        <a class="navbar-brand" href="/">EduPortal</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('courses.index') }}">Courses</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('courses.create') }}">Add Course</a></li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Available Courses</h2>
        <a href="{{ route('courses.create') }}" class="btn btn-danger">+ Add Course</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        @forelse($courses as $course)
        <div class="col-md-4">
            <div class="card h-100">
                <img src="https://via.placeholder.com/400x200/1a1a2e/ffffff?text={{ urlencode($course->title) }}"
                     class="card-img-top" alt="{{ $course->title }}">
                <div class="card-body">
                    <h5 class="card-title fw-bold">{{ $course->title }}</h5>
                    <p class="instructor">👨‍🏫 {{ $course->instructor }}</p>
                    <p class="card-text text-muted">{{ $course->description }}</p>
                    <button class="btn-enroll mb-2">Enroll Now</button>
                    <div class="d-flex gap-2 mt-2">
                        <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-sm btn-warning w-50">Edit</a>
                        <form action="{{ route('courses.destroy', $course->id) }}" method="POST" class="w-50">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger w-100"
                                onclick="return confirm('Delete this course?')">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center">No courses yet. <a href="{{ route('courses.create') }}">Add one!</a></div>
        </div>
        @endforelse
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>php artisan serve