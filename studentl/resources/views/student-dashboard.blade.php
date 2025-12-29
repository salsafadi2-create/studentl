<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم الطالب | AI Filter</title>
    <link rel="icon" href="./image/contacts_product_24dp_E3E3E3_FILL0_wght400_GRAD0_opsz24.png">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        html {
    scroll-behavior: smooth;
}
        :root {
            --main-bg: #0f172a;
            --card-bg: #1e293b;
            --accent-color: #2dd4bf; /* Teal */
            --text-color: #ffffff;
            --secondary-text: #94a3b8;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--main-bg);
            color: var(--text-color);
        }

        /* Navbar Styling */
        .navbar {
            background-color: rgba(30, 41, 59, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #334155;
            padding: 1rem 2rem;
        }

        .navbar-brand {
            color: var(--accent-color) !important;
            font-weight: bold;
            font-size: 1.5rem;
        }

        .nav-link {
            color: var(--text-color) !important;
            margin-left: 15px;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: var(--accent-color) !important;
        }

        /* Stats Cards */
        .glass-card {
            background-color: var(--card-bg);
            border: 1px solid #334155;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.5);
            transition: transform 0.3s ease;
        }
        
        .glass-card:hover {
            transform: translateY(-5px);
            border-color: var(--accent-color);
        }

        .stat-icon {
            font-size: 2rem;
            color: var(--accent-color);
            margin-bottom: 10px;
        }

        /* Analysis Section */
        .analysis-area textarea {
            background-color: #0f172a;
            border: 1px solid #334155;
            color: white;
            width: 100%;
            height: 200px;
            padding: 15px;
            border-radius: 10px;
            resize: none;
        }

        .analysis-area textarea:focus {
            outline: none;
            border-color: var(--accent-color);
        }

        .main-btn {
            background: linear-gradient(45deg, #2dd4bf, #3b82f6);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
            width: 100%;
            margin-top: 15px;
        }

        .main-btn:hover {
            opacity: 0.9;
            transform: scale(1.02);
        }

        /* History Table */
        .table-dark-custom {
            background-color: var(--card-bg);
            border-radius: 10px;
            overflow: hidden;
        }
        .table-dark-custom th, .table-dark-custom td {
            background-color: var(--card-bg);
            border-color: #334155;
            color: #cbd5e1;
            padding: 15px;
            vertical-align: middle;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
        }
        .bg-safe { background-color: rgba(34, 197, 94, 0.2); color: #4ade80; }
        .bg-warning { background-color: rgba(234, 179, 8, 0.2); color: #facc15; }
        .bg-danger { background-color: rgba(239, 68, 68, 0.2); color: #f87171; }

    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-wand-magic-sparkles"></i> AI Filter
            </a>
            
            <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
    <li class="nav-item"><a class="nav-link active" href="#">لوحة القيادة</a></li>
    <li class="nav-item"><a class="nav-link" href="#analysis">فحص جديد</a></li>
    <li class="nav-item"><a class="nav-link" href="#history">السجل</a></li>
    <li class="nav-item"><a class="nav-link" href="#plans">باقات الاشتراك</a></li>
</ul>
                
                <div class="d-flex align-items-center gap-3">
                    <div class="text-white text-end">
                        <small class="text-secondary d-block" style="font-size: 0.7rem;">أهلاً بك</small>
                        <span class="fw-bold">{{ $student->name }}</span>
                    </div>
                    <a href="{{ route('student.logout') }}" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                        <i class="fas fa-sign-out-alt"></i> خروج
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container" style="margin-top: 100px;">

        <div class="row mb-5">
           
            
            <div class="col-md-4 mb-3">
                <div class="glass-card text-center">
                    <i class="fas fa-bolt stat-icon"></i>
                    <h3>الخطة الحالية</h3>
                    <p class="text-secondary">الباقة الأساسية (Free)</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="glass-card text-center">
                    <i class="fas fa-file-alt stat-icon"></i>
                    <h3>عمليات الفحص</h3>
                    <p class="text-secondary">{{ $scans->count() }} عملية</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="glass-card text-center">
                    <i class="fas fa-shield-alt stat-icon"></i>
                    <h3>حالة الحساب</h3>
                    <p class="text-success">نشط وآمن</p>
                </div>
            </div>
        </div>

        <section id="analysis" class="row justify-content-center mb-5">
            <div class="col-lg-10">
                <div class="glass-card p-5">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold mb-2">محرك <span style="color: var(--accent-color);">التحليل الذكي</span></h2>
                        <p class="text-secondary">ضع النص هنا للكشف عن نسبة الذكاء الاصطناعي</p>
                    </div>

                    <div class="mb-3">
                        @if(session('success'))
                            <div class="alert alert-success d-flex align-items-center" role="alert">
                                <i class="fas fa-check-circle me-2 ms-2"></i>
                                <div>{{ session('success') }}</div>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger" role="alert">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-exclamation-triangle me-2 ms-2"></i>
                                    <strong>يوجد أخطاء في المدخلات:</strong>
                                </div>
                                <ul class="mb-0" style="padding-right: 1.5rem;">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                    <form action="{{ route('student.scan') }}" method="POST" class="analysis-area">
                        @csrf
                        <div class="mb-3">
                            <textarea name="text_content" placeholder="الصق نص إجابة الطالب هنا... (بحد أدنى 50 كلمة)" required></textarea>
                        </div>

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div class="upload-options">
                                <input type="file" id="file-upload" hidden>
                                <label for="file-upload" class="btn btn-outline-light btn-sm">
                                    <i class="fas fa-file-upload me-2"></i> رفع ملف (قريباً)
                                </label>
                            </div>
                            <span class="text-secondary text-sm">عدد الكلمات: <span id="word-count">0</span></span>
                        </div>

                        <button type="submit" class="main-btn mt-4">
                            <i class="fas fa-search-nodes me-2"></i> ابدأ الفحص الآن
                        </button>
                    </form>
                </div>
            </div>
        </section>

        <section id="history" class="mb-5">
            <h3 class="fw-bold mb-4 border-bottom border-secondary pb-2">آخر عمليات الفحص</h3>
            
            <div class="table-responsive">
                <table class="table table-dark-custom w-100">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>عنوان النص/الملف</th>
                            <th>عدد الكلمات</th>
                            <th>نسبة AI</th>
                            <th>الحالة</th>
                            <th>تقرير</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($scans->count() > 0)
                            @foreach($scans as $scan)
                                <tr>
                                    <td>{{ $scan->created_at->format('Y-m-d') }}</td>
                                    
                                    <td>{{ Str::limit($scan->title, 30) }}</td>
                                    
                                    <td>{{ $scan->word_count }}</td>
                                    
                                    <td class="fw-bold {{ $scan->ai_percentage > 50 ? 'text-danger' : ($scan->ai_percentage > 20 ? 'text-warning' : 'text-success') }}">
                                        {{ $scan->ai_percentage }}%
                                    </td>
                                    
                                    <td>
                                        @if($scan->ai_percentage > 50)
                                            <span class="status-badge bg-danger">مرفوض (AI عالي)</span>
                                        @elseif($scan->ai_percentage > 20)
                                            <span class="status-badge bg-warning">مشكوك فيه</span>
                                        @else
                                            <span class="status-badge bg-safe">سليم (Human)</span>
                                        @endif
                                    </td>
                                    
                                  
                                    <td>
    <div class="d-flex gap-2">
        <button class="btn btn-sm btn-outline-info" title="التفاصيل">
            <i class="fas fa-eye"></i>
        </button>

        <form action="{{ route('student.scan.delete', $scan->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger" title="حذف" onclick="return confirm('هل أنت متأكد أنك تريد حذف هذا السجل؟ لا يمكن التراجع عن هذا الإجراء.')">
                <i class="fas fa-trash-alt"></i>
            </button>
        </form>
    </div>
</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="fas fa-folder-open fa-2x mb-2 d-block"></i>
                                    لا يوجد سجلات فحص سابقة. ابدأ أول فحص لك الآن!
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </section>

    </div>
    <section id="plans" class="mb-5" style="scroll-margin-top: 100px;">
    <div class="text-center mb-5">
        <h2 class="fw-bold">باقات <span style="color: var(--accent-color);">الاشتراك</span></h2>
        <p class="text-secondary">اختر الخطة المناسبة لاحتياجاتك الأكاديمية</p>
    </div>

    <div class="row justify-content-center align-items-center">
        
        <div class="col-md-5 mb-4">
            <div class="glass-card text-center p-4 h-100 position-relative">
                <h3 class="fw-bold mb-3">الأساسية</h3>
                <h2 class="display-4 fw-bold mb-4">0$ <small class="fs-6 text-secondary">/ شهر</small></h2>
                
                <ul class="list-unstyled text-start d-inline-block mx-auto mb-4">
                    <li class="mb-3"><i class="fas fa-check text-success me-2"></i> عمليات فحص يومياً: 5</li>
                    <li class="mb-3"><i class="fas fa-check text-success me-2"></i> حد أقصى للكلمات: 500</li>
                    <li class="mb-3 text-secondary"><i class="fas fa-times text-danger me-2"></i> تقارير PDF مفصلة</li>
                    <li class="mb-3 text-secondary"><i class="fas fa-times text-danger me-2"></i> دعم فني أولوية</li>
                </ul>

                <button class="btn btn-outline-light w-100 rounded-pill py-2 disabled">الباقة الحالية</button>
            </div>
        </div>

        <div class="col-md-5 mb-4">
            <div class="glass-card text-center p-4 h-100 position-relative border-2" style="border-color: var(--accent-color); transform: scale(1.02); box-shadow: 0 0 20px rgba(45, 212, 191, 0.2);">
                
                <div class="position-absolute top-0 start-50 translate-middle">
                    <span class="badge bg-primary px-3 py-2 rounded-pill shadow">الأكثر شيوعاً</span>
                </div>

                <h3 class="fw-bold mb-3 mt-2" style="color: var(--accent-color);">الاحترافية</h3>
                <h2 class="display-4 fw-bold mb-4">15$ <small class="fs-6 text-secondary">/ شهر</small></h2>
                
                <ul class="list-unstyled text-start d-inline-block mx-auto mb-4">
                    <li class="mb-3"><i class="fas fa-check text-success me-2"></i> فحص غير محدود</li>
                    <li class="mb-3"><i class="fas fa-check text-success me-2"></i> حد أقصى للكلمات: 5000</li>
                    <li class="mb-3"><i class="fas fa-check text-success me-2"></i> تقارير PDF مفصلة</li>
                    <li class="mb-3"><i class="fas fa-check text-success me-2"></i> دعم فني 24/7</li>
                </ul>

<a href="{{ route('student.subscribe') }}" class="main-btn d-block text-decoration-none rounded-pill">
    اشترك الآن
</a>            </div>
        </div>

    </div>
</section>

    <footer class="text-center py-4 text-secondary mt-5 border-top border-secondary">
        <p class="mb-0">© 2025 AI Filter Project. تم التطوير بواسطة <span class="text-teal-400">Shahed E.</span></p>
    </footer>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const textarea = document.querySelector('textarea');
        const countSpan = document.getElementById('word-count');
        
        textarea.addEventListener('input', function() {
            const text = this.value.trim();
            // تحسين عداد الكلمات ليتجاهل المسافات الفارغة المتعددة
            const count = text === '' ? 0 : text.split(/\s+/).length;
            countSpan.innerText = count;
        });
    </script>
</body>
</html>