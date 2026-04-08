<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS Pro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans">
    <div class="min-h-screen grid place-items-center px-4">
        <div class="glass-card max-w-xl p-8 text-center">
            <h1 class="text-4xl font-bold bg-gradient-to-r from-indigo-600 to-cyan-500 bg-clip-text text-transparent">LMS Pro</h1>
            <p class="mt-3 text-slate-600">Modern B2C learning platform with role-based dashboards.</p>
            <div class="mt-6 flex justify-center gap-3">
                <a href="{{ route('home') }}" class="btn-primary">Go Home</a>
                <a href="{{ route('courses.index') }}" class="btn-muted">View Courses</a>
            </div>
        </div>
    </div>
</body>
</html>
