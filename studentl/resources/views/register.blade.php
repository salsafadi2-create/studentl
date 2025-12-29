<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب جديد</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #0f172a; }
        .glass-card { background-color: #1e293b; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.5); }
    </style>
</head>
<body class="h-screen flex items-center justify-center">

    <div class="glass-card w-full max-w-md p-8 rounded-2xl border border-slate-800 mx-4">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-white">حساب طالب جديد</h1>
        </div>

        <form action="{{ route('student.register.submit') }}" method="POST" class="space-y-4">
            @csrf
            
            <div class="relative">
                <input type="text" name="name" required placeholder="الاسم الكامل" class="w-full pr-4 pl-10 py-3 rounded-lg text-gray-700 focus:outline-none focus:ring-2 focus:ring-teal-400">
            </div>

            <div class="relative">
                <input type="text" name="student_id" required placeholder="الرقم الجامعي" class="w-full pr-4 pl-10 py-3 rounded-lg text-gray-700 focus:outline-none focus:ring-2 focus:ring-teal-400">
            </div>

            <div class="relative">
                <input type="email" name="email" required placeholder="البريد الإلكتروني" class="w-full pr-4 pl-10 py-3 rounded-lg text-gray-700 focus:outline-none focus:ring-2 focus:ring-teal-400">
            </div>

            <div class="relative">
                <input type="password" name="password" required placeholder="كلمة المرور" class="w-full pr-4 pl-10 py-3 rounded-lg text-gray-700 focus:outline-none focus:ring-2 focus:ring-teal-400">
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-teal-400 to-blue-500 text-white font-bold py-3 rounded-lg hover:opacity-90 transition transform hover:scale-105">
                إنشاء الحساب
            </button>
        </form>

        <div class="mt-6 text-center text-gray-400 text-sm">
            لديك حساب بالفعل؟ <a href="{{ route('student.login') }}" class="text-teal-400 hover:underline">تسجيل الدخول</a>
        </div>
    </div>
</body>
</html>