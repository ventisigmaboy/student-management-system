<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <div class="container mt-5">
        @yield('content')
    </div>

    <!--  Working Bootstrap JS Bundle (with Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
