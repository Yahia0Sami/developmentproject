<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>حاسبة السعرات | PulsePath</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', 'Inter', sans-serif; background-color: #f8f9fa; }
        .navbar-brand { font-weight: bold; letter-spacing: 1px; }
        .calculator-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            background: white;
        }
        .btn-primary { background-color: #0d6efd; border: none; padding: 12px; font-weight: 700; }
        .form-label { font-weight: 600; color: #333; font-size: 0.95rem; }
        .form-control, .form-select { border-radius: 8px; padding: 10px; border: 1px solid #dee2e6; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">PULSE<span class="text-primary">PATH</span></a>
        </div>
    </nav>

    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="calculator-card p-4 p-md-5">
                        <div class="mb-4 text-center">
                            <h2 class="fw-bold text-dark">حاسبة السعرات الحرارية</h2>
                            <p class="text-muted">أدخل بياناتك لربط خطتك الغذائية مع تدريباتك الرياضية.</p>
                        </div>

                        <form action="{{ route('calories.store') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label d-block mb-2">الجنس</label>
                                    <div class="d-flex gap-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="gender" id="male" value="male" checked>
                                            <label class="form-check-label" for="male">ذكر</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="gender" id="female" value="female">
                                            <label class="form-check-label" for="female">أنثى</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">العمر</label>
                                    <input type="number" name="age" class="form-control" placeholder="مثال: 25" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">الوزن (كجم)</label>
                                    <input type="number" step="0.1" name="weight" class="form-control" placeholder="75" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">الطول (سم)</label>
                                    <input type="number" name="height" class="form-control" placeholder="180" required>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">مستوى النشاط البدني</label>
                                    <select name="activity" class="form-select">
                                        <option value="sedentary">خامل (عمل مكتبي، بدون تمارين)</option>
                                        <option value="light">نشاط خفيف (تمارين 1-3 أيام في الأسبوع)</option>
                                        <option value="moderate" selected>نشاط متوسط (تمارين 3-5 أيام في الأسبوع)</option>
                                        <option value="active">نشط جداً (تمارين يومية قوية)</option>
                                        <option value="very_active">رياضي محترف (تمارين شاقة مرتين يومياً)</option>
                                    </select>
                                </div>

                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary w-100 fs-5">احسب احتياجاتي الآن</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-white border-top py-4 mt-5 text-center text-muted small">
        <p>&copy; 2025 جميع الحقوق محفوظة لشركة PulsePath Fitness.</p>
    </footer>

</body>
</html>