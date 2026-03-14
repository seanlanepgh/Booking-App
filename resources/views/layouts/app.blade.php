<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Tailwind CSS CDN (optional) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Include your custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="bg-gray-100 font-sans">
    <!-- Main content -->
    <main>
        @yield('content')
    </main>

    <!-- Optional: Include JS -->
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>