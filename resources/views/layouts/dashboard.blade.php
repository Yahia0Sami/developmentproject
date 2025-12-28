<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">

<!-- Sidebar -->
<aside class="w-64 bg-gray-900 text-white p-6">
    <h2 class="text-xl font-bold mb-6">@yield('role')</h2>

    <nav class="space-y-3">
        @yield('menu')
    </nav>
</aside>

<!-- Main Content -->
<main class="flex-1 p-8">
    @yield('content')
</main>

</body>
</html>
