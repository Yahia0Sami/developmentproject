<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PulsePath Fitness | Move with Purpose</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1500&q=80');
            background-size: cover;
            background-position: center;
            height: 80vh;
            color: white;
            display: flex;
            align-items: center;
        }
        .card-img-top { height: 200px; object-fit: cover; }
        .btn-primary { background-color: #0d6efd; border: none; padding: 10px 25px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">PULSE<span class="text-primary">PATH</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#workouts">Workouts</a></li>
                    <li class="nav-item"><a class="nav-link" href="#shop">Shop</a></li>
                    <li class="nav-item"><a class="btn btn-outline-primary ms-lg-3" href="#">Join Now</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section text-center">
        <div class="container">
            <h1 class="display-2 fw-bold mb-3">REDEFINE YOUR LIMITS</h1>
            <p class="lead mb-5">Premium training programs and high-performance gear for the modern athlete.</p>
            <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                <a href="#workouts" class="btn btn-primary btn-lg px-4">Start Training</a>
                <a href="#shop" class="btn btn-outline-light btn-lg px-4">View Gear</a>
            </div>
        </div>
    </header>

    <section id="about" class="py-5 bg-light">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-4">Why PulsePath?</h2>
                    <p class="text-muted">At PulsePath, we bridge the gap between amateur effort and professional results. Our philosophy is built on <strong>Functional Longevity</strong>—ensuring you move better, longer.</p>
                    <p class="text-muted mb-4">Every workout in our library is vetted by certified trainers, and every piece of gear in our shop is tested for durability in extreme conditions.</p>
                    <button class="btn btn-dark">Our Full Story</button>
                </div>
                <div class="col-lg-6 mt-4 mt-lg-0">
                    <img src="https://images.unsplash.com/photo-1571731956622-39cb495262f7?auto=format&fit=crop&w=800&q=80" class="img-fluid rounded shadow" alt="Fitness Training">
                </div>
            </div>
        </div>
    </section>

    <section id="workouts" class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Signature Workouts</h2>
            <p class="text-muted">Choose your path to excellence.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=500&q=60" class="card-img-top" alt="HIIT">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Apex HIIT</h5>
                        <p class="card-text text-muted">Explosive intervals designed to torch calories and boost heart health.</p>
                        <a href="#" class="btn btn-outline-primary btn-sm">View Routine</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-primary">
                    <img src="https://images.unsplash.com/photo-1581009146145-b5ef03a7403f?auto=format&fit=crop&w=500&q=60" class="card-img-top" alt="Strength">
                    <div class="card-body text-center">
                        <span class="badge bg-primary mb-2">Popular</span>
                        <h5 class="card-title fw-bold">Titan Strength</h5>
                        <p class="card-text text-muted">Master the art of the heavy lift and build foundational power.</p>
                        <a href="#" class="btn btn-primary btn-sm">Join Program</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=500&q=60" class="card-img-top" alt="Yoga">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Zenith Flow</h5>
                        <p class="card-text text-muted">Improve mobility and mental clarity with our guided yoga sessions.</p>
                        <a href="#" class="btn btn-outline-primary btn-sm">Start Flow</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="shop" class="bg-dark text-white py-5">
        <div class="container py-4">
            <h2 class="text-center fw-bold mb-5">Premium Pulse Gear</h2>
            <div class="row g-4">
                <div class="col-6 col-lg-3">
                    <div class="bg-secondary rounded p-3 text-center">
                        <div class="mb-3">👟</div>
                        <h6>Aero Sneakers</h6>
                        <p class="small">$120.00</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="bg-secondary rounded p-3 text-center">
                        <div class="mb-3">🎒</div>
                        <h6>Base Duffel</h6>
                        <p class="small">$45.00</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="bg-secondary rounded p-3 text-center">
                        <div class="mb-3">🥤</div>
                        <h6>Hydro Bottle</h6>
                        <p class="small">$25.00</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="bg-secondary rounded p-3 text-center">
                        <div class="mb-3">⌚</div>
                        <h6>Pulse Tracker</h6>
                        <p class="small">$199.00</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-white border-top py-4">
        <div class="container text-center text-muted small">
            <p>&copy; 2025 PulsePath Fitness Inc. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>