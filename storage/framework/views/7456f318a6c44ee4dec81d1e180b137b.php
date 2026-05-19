<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduPortal - Online Courses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', sans-serif; color: #333; }
        .navbar { background-color: #1a1a2e; }
        .navbar-brand { font-size: 1.5rem; font-weight: bold; color: #e94560 !important; }
        .nav-link { color: #fff !important; }
        .nav-link:hover { color: #e94560 !important; }
        .site-header { background: linear-gradient(135deg, #1a1a2e, #16213e); color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .site-header .company-name { font-size: 1.2rem; font-weight: bold; color: #e94560; }
        .site-header .user-info { font-size: 0.9rem; color: #ccc; }
        .hero { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); color: white; padding: 80px 0; text-align: center; }
        .hero h1 { font-size: 3rem; font-weight: bold; }
        .hero p { font-size: 1.2rem; color: #ccc; }
        .courses-section { padding: 60px 0; background-color: #f8f9fa; }
        .courses-section h2 { text-align: center; margin-bottom: 40px; font-weight: bold; color: #1a1a2e; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .card:hover { transform: translateY(-8px); box-shadow: 0 8px 25px rgba(0,0,0,0.2); }
        .card-img-top { border-radius: 12px 12px 0 0; height: 200px; object-fit: cover; }
        .card-title { font-weight: bold; color: #1a1a2e; }
        .instructor { color: #e94560; font-size: 0.9rem; font-weight: 600; }
        .btn-enroll { background-color: #e94560; color: white; border: none; border-radius: 8px; padding: 8px 20px; width: 100%; font-weight: 600; transition: background-color 0.3s; }
        .btn-enroll:hover { background-color: #1a1a2e; color: white; }
        footer { background-color: #1a1a2e; color: #ccc; text-align: center; padding: 20px 0; }
        footer a { color: #e94560; text-decoration: none; }
        .error-msg { color: red; font-size: 0.85rem; display: none; }
    </style>
</head>
<body>

    <!-- Top Header -->
    <div class="site-header">
        <div class="d-flex align-items-center gap-3">
            <img src="https://via.placeholder.com/40x40/e94560/ffffff?text=EP" alt="Logo" style="border-radius:8px;">
            <span class="company-name">EduPortal</span>
        </div>
        <div class="user-info">
            <?php if(auth()->guard()->check()): ?>
                Welcome, <strong><?php echo e(Auth::user()->name); ?></strong>
            <?php else: ?>
                Welcome, <strong>Guest</strong>
            <?php endif; ?>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">EduPortal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('courses.index')); ?>">Courses</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
                    <?php if(auth()->guard()->check()): ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo e(route('home')); ?>">Dashboard</a></li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('logout')); ?>"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                            <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none"><?php echo csrf_field(); ?></form>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo e(route('login')); ?>">Sign In</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo e(route('register')); ?>">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Learn Without Limits</h1>
            <p>Explore thousands of courses and advance your career today.</p>
            <div class="mt-4 d-flex justify-content-center">
                <div style="width: 500px;">
                    <div class="input-group">
                        <input type="text" id="searchInput" class="form-control form-control-lg"
                            placeholder="Search for a course...">
                        <button class="btn btn-danger btn-lg" onclick="validateSearch()">Search</button>
                    </div>
                    <span class="error-msg" id="searchError">⚠️ Please enter a course name to search!</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Course Cards Section -->
    <section class="courses-section">
        <div class="container">
            <h2>Available Courses</h2>
            <div class="row g-4">
                <?php $__empty_1 = true; $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="col-md-4">
                    <div class="card h-100">
                        <img src="<?php echo e(asset('images/' . $course->image)); ?>"
                            class="card-img-top" alt="<?php echo e($course->title); ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo e($course->title); ?></h5>
                            <p class="instructor">👨‍🏫 <?php echo e($course->instructor); ?></p>
                            <p class="card-text text-muted"><?php echo e($course->description); ?></p>
                            <button class="btn-enroll">Enroll Now</button>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">No courses available!</div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2025 <a href="#">EduPortal</a>. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function validateSearch() {
            const input = document.getElementById('searchInput').value.trim();
            const error = document.getElementById('searchError');
            if (input === '') {
                error.style.display = 'block';
            } else {
                error.style.display = 'none';
                alert('Searching for: ' + input);
            }
        }
    </script>

</body>
</html><?php /**PATH C:\xampp\htdocs\fahadweb-app\resources\views/welcome.blade.php ENDPATH**/ ?>