<!DOCTYPE html>
<html>
<head>
    <title>@yield('title','Student Management System')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #f4f6f9; }
        .navbar-brand { font-weight: bold; }
        footer { font-size: 13px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
<div class="container">

    <a class="navbar-brand" href="#">
        Student Management System
    </a>

    <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">

            @auth('student')
                <li class="nav-item">
                    <span class="nav-link text-white">
                        {{ auth('student')->user()->name }}
                    </span>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/student/logout">Logout</a>
                </li>
            @endauth

            @auth('hod')
                <li class="nav-item">
                    <span class="nav-link text-white">
                        HOD – {{ auth('hod')->user()->department }}
                    </span>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/hod/logout">Logout</a>
                </li>
            @endauth

        </ul>
    </div>
</div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

<footer class="text-center mt-5 mb-3 text-muted">
    © {{ date('Y') }} Student Management System | Laravel Project
</footer>

</body>
</html>
