<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نتائجك الغذائية | PulsePath</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #f8f9fa; }
        .navbar-brand { font-weight: bold; }
        .result-card {
            border: none;
            border-radius: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .result-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        .cal-number { font-size: 3rem; font-weight: 800; line-height: 1; }
        .label-text { font-weight: 700; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 10px; }
        
        /* التدرجات اللونية للأهداف */
        .bg-cut { background: linear-gradient(135deg, #ffc107, #ff9800); color: #000; }
        .bg-maintain { background: linear-gradient(135deg, #0d6efd, #0b5ed7); color: #fff; }
        .bg-bulk { background: linear-gradient(135deg, #198754, #146c43); color: #fff; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">PULSE<span class="text-primary">PATH</span></a>
        </div>
    </nav>

    <div class="container py-5 text-center">
        <header class="mb-5">
            <h1 class="fw-bold display-5">خطة السعرات اليومية</h1>
            <p class="lead text-muted">استراتيجية التغذية المخصصة بناءً على ملفك الشخصي.</p>
        </header>

        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card result-card h-100 border-0">
                    <div class="card-body bg-cut rounded-top p-4">
                        <span class="label-text">خسارة الوزن (تنشيف)</span>
                        <div class="cal-number my-3">{{ $cut }}</div>
                        <p class="mb-0 fw-bold">سعرة حرارية / يوم</p>
                    </div>
                    <div class="card-body bg-white rounded-bottom p-4">
                        <small class="text-muted">مثالي لحرق الدهون مع الحفاظ على الكتلة العضلية.</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card result-card h-100 border-0">
                    <div class="card-body bg-maintain rounded-top p-4">
                        <span class="label-text">المحافظة على الوزن</span>
                        <div class="cal-number my-3">{{ $maintain }}</div>
                        <p class="mb-0 fw-bold">سعرة حرارية / يوم</p>
                    </div>
                    <div class="card-body bg-white rounded-bottom p-4">
                        <small class="text-muted">للبقاء على وزنك الحالي مع طاقة مثالية للتمارين.</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card result-card h-100 border-0">
                    <div class="card-body bg-bulk rounded-top p-4">
                        <span class="label-text">زيادة الوزن (تضخيم)</span>
                        <div class="cal-number my-3">{{ $bulk }}</div>
                        <p class="mb-0 fw-bold">سعرة حرارية / يوم</p>
                    </div>
                    <div class="card-body bg-white rounded-bottom p-4">
                        <small class="text-muted">التركيز على بناء العضلات وتحسين القوة البدنية.</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-5">
            <a href="{{ route('calories.create') }}" class="btn btn-dark btn-lg px-5 py-3 rounded-pill">إعادة الحساب 🔄</a>
            <p class="mt-4 text-muted small">تم الحساب بناءً على معادلة Mifflin-St Jeor العلمية.</p>
        </div>
    </div>

</body>
</html>