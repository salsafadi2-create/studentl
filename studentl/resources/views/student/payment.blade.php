<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إتمام الاشتراك | AI Filter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #0f172a; color: white; }
        .glass-card { background-color: #1e293b; border: 1px solid #334155; border-radius: 15px; padding: 30px; }
        .form-control { background-color: #0f172a; border: 1px solid #334155; color: white; padding: 12px; }
        .main-btn { background: linear-gradient(45deg, #2dd4bf, #3b82f6); border: none; color: white; padding: 12px; width: 100%; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="glass-card">
                    <h3 class="text-center mb-4">دفع اشتراك الباقة الاحترافية</h3>
                    
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('student.subscribe.process') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="mb-2 text-secondary">الاسم على البطاقة</label>
                            <input type="text" name="card_name" class="form-control" required placeholder="Ahmed Ali">
                        </div>
                        <div class="mb-3">
                            <label class="mb-2 text-secondary">رقم البطاقة</label>
                            <input type="text" name="card_number" class="form-control" required placeholder="0000 0000 0000 0000">
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="mb-2 text-secondary">تاريخ الانتهاء</label>
                                <input type="text" name="expiry" class="form-control" required placeholder="MM/YY">
                            </div>
                            <div class="col-6 mb-3">
                                <label class="mb-2 text-secondary">CVC</label>
                                <input type="text" name="cvc" class="form-control" required placeholder="123">
                            </div>
                        </div>
                        <button type="submit" class="main-btn mt-3">تأكيد الدفع (15$)</button>
                        <a href="{{ route('student.dashboard') }}" class="btn btn-link text-secondary w-100 mt-2">إلغاء والعودة</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>