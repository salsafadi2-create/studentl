<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بوابة الطالب - تسجيل الدخول</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #0f172a;
        }
        .glass-card {
            background-color: #1e293b;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.5), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        .input-dark {
            background-color: #0f172a;
            border: 1px solid #334155;
            color: white;
        }
        .input-dark:focus {
            border-color: #2dd4bf;
            outline: none;
        }
    </style>
</head>
<body class="h-screen flex items-center justify-center">

    <div class="glass-card w-full max-w-md p-8 rounded-2xl border border-slate-700 mx-4">
        
        <div class="text-center mb-6">
            <div class="mx-auto w-20 h-20 mb-4 text-teal-400">
                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
                </svg>
            </div>
            
            <h1 class="text-3xl font-bold text-white mb-2">بوابة الطالب</h1>
            <p class="text-slate-400 text-sm">سجل دخولك لرفع ملفاتك وفحصها</p>
        </div>

        @if(session('error'))
            <div class="bg-red-500/10 border border-red-500 text-red-400 px-4 py-3 rounded-lg mb-6 text-sm text-center">
                ⚠️ {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500 text-red-400 px-4 py-3 rounded-lg mb-6 text-sm text-center">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('student.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    
                </div>
                <input type="email" name="email" required value="{{ old('email') }}" placeholder="البريد الإلكتروني الجامعي" class="input-dark w-full pr-4 pl-10 py-3 rounded-lg placeholder-slate-500 transition-colors">
            </div>

            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <input type="password" name="password" required placeholder="كلمة المرور" class="input-dark w-full pr-4 pl-10 py-3 rounded-lg placeholder-slate-500 transition-colors">
            </div>

            <button type="submit" class="w-full bg-teal-400 hover:bg-teal-500 text-slate-900 font-bold py-3 rounded-lg transition duration-300 shadow-lg shadow-teal-500/20">
                دخول الطالب
            </button>
        </form>

        <div class="mt-6 text-center space-y-3">
            <p class="text-slate-400 text-sm">
                ليس لديك حساب؟ 
                <a href="{{ route('student.register.form') }}" class="text-teal-400 hover:text-teal-300 font-semibold transition-colors">إنشاء حساب جديد</a>
            </p>
            
            <a href="{{ url('/') }}" class="inline-flex items-center text-slate-500 hover:text-slate-300 text-sm transition-colors">
                <span class="ml-2">العودة لاختيار الهوية</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
        </div>

    </div>

</body>
</html>