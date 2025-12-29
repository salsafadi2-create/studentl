<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بوابة الإدارة</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #0f172a; }
        .glass-card { background-color: #1e293b; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.5); }
        .input-dark { background-color: #0f172a; border: 1px solid #334155; color: white; }
        .input-dark:focus { border-color: #3b82f6; outline: none; }
    </style>
</head>
<body class="h-screen flex items-center justify-center">

    <div class="glass-card w-full max-w-md p-8 rounded-2xl border border-slate-700 mx-4">
        
        <div class="text-center mb-8">
            <div class="mx-auto w-20 h-20 mb-4 text-sky-500">
                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M12.516 2.17a.75.75 0 00-1.032 0 11.209 11.209 0 01-7.877 3.08.75.75 0 00-.722.515A12.74 12.74 0 002.25 9.75c0 5.942 4.064 10.933 9.563 12.348a.749.749 0 00.374 0c5.499-1.415 9.563-6.406 9.563-12.348 0-1.352-.172-2.67-.514-3.903a.75.75 0 00-.722-.515 11.208 11.208 0 01-7.877-3.08zM12 17.25a5.25 5.25 0 100-10.5 5.25 5.25 0 000 10.5z" clip-rule="evenodd" />
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">بوابة الإدارة</h1>
            <p class="text-slate-400 text-sm">قم بتسجيل الدخول لإدارة النظام</p>
        </div>

        <form action="" method="POST" class="space-y-5">
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                </div>
                <input type="email" placeholder="البريد الإلكتروني الإداري" class="input-dark w-full pr-4 pl-10 py-3 rounded-lg placeholder-slate-500 transition-colors">
            </div>

            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                </div>
                <input type="password" placeholder="كلمة المرور" class="input-dark w-full pr-4 pl-10 py-3 rounded-lg placeholder-slate-500 transition-colors">
            </div>

            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" /></svg>
                </div>
                <input type="password" placeholder="رمز الأمان (Admin Key)" class="input-dark w-full pr-4 pl-10 py-3 rounded-lg placeholder-slate-500 transition-colors">
            </div>

            <button type="submit" class="w-full bg-sky-500 hover:bg-sky-600 text-white font-bold py-3 rounded-lg transition duration-300 shadow-lg shadow-sky-500/30">
                دخول المسؤول
            </button>
        </form>

        <div class="mt-6 text-center">
            <p class="text-slate-400 text-sm">
                هل أنت مسؤول جديد؟ 
                <a href="/admin/register" class="text-sky-500 hover:text-sky-400 font-bold transition-colors">تقديم طلب صلاحيات</a>
            </p>
        </div>

        <div class="mt-4 text-center border-t border-slate-700/50 pt-4">
            <a href="/" class="inline-flex items-center text-slate-500 hover:text-slate-300 text-sm transition-colors gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
                <span>العودة لاختيار الهوية</span>
            </a>
        </div>
    </div>
</body>
</html>