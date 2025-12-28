<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Fitness System') }}</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="text-xl font-bold text-blue-600">
                Fitness System
            </a>

            <div class="space-x-4">
                @auth
                    <a href="{{ route('workouts.index') }}"
                       class="text-gray-700 hover:text-blue-600">
                        Workouts
                    </a>
                @else
                   
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1 py-10 px-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t text-center py-4 text-gray-500 text-sm">
        © {{ date('Y') }} Fitness System — All rights reserved.
    </footer>

</body>
</html>
