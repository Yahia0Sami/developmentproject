<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Fitness Hub') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: 'Figtree', sans-serif;
            background-color: #f7f9fc;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .content-area {
            flex: 1; /* Ensures the main content area takes up remaining space */
        }
        .footer {
            background-color: #343a40;
            color: #fff;
        }
    </style>
</head>
<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                <i class="bi bi-fire me-1"></i> Fitness Hub
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="bi bi-receipt"></i>Home</a>
                        </li>
                    <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.orders.index') }}"><i class="bi bi-receipt"></i> All Orders</a>
                        </li>
                    <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.products.index') }}"><i class="bi bi-receipt"></i> All Products</a>
                        </li>
                    
                    {{-- Dynamic Links based on Role --}}
                    @auth
                        {{-- NEW: Link for all authenticated users to view their orders --}}
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('orders.index') }}"><i class="bi bi-receipt"></i> All Orders</a>
                        </li>
                        
                        {{-- Store Admin Links: Updated Orders link --}}
                        @if(Auth::user()->role === 'storeadmin')
                            <li class="nav-item">
                                <a class="nav-link text-warning fw-semibold" href="{{ route('admin.products.index') }}"><i class="bi bi-box-seam"></i> Products (Admin)</a>
                            </li>
                        {{-- Trainer Links (To be implemented later) --}}
                        @elseif(Auth::user()->role === 'trainer')
                            <li class="nav-item">
                                <a class="nav-link text-info fw-semibold" href="#"><i class="bi bi-lightning-charge"></i> Workouts</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-info fw-semibold" href="#"><i class="bi bi-clipboard-check"></i> Plans</a>
                            </li>
                        {{-- Standard User Links (These links are kept for other standard features) --}}
                        @else 
                            <li class="nav-item">
                                <a class="nav-link" href="#"><i class="bi bi-shop"></i> Shop</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#"><i class="bi bi-card-list"></i> My Plans</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#"><i class="bi bi-cart"></i> Cart</a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <!-- Right Side Of Navbar -->
                <ul class="navbar-nav ms-auto">
                    @guest
                        @if (Route::has('login'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">Login</a>
                            </li>
                        @endif
                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">Register</a>
                            </li>
                        @endif
                    @else
                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                <i class="bi bi-person-circle"></i> {{ Auth::user()->name }} ({{ Auth::user()->role }})
                            </a>

                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                {{-- Placeholder for Profile --}}
                                <a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i> Profile Settings</a>
                                
                                <hr class="dropdown-divider">

                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault();
                                                 document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-right me-2"></i> {{ __('Logout') }}
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="content-area">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer mt-auto py-4">
        <div class="container text-center">
            <p class="mb-0">Fitness Hub &copy; {{ date('Y') }}. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
