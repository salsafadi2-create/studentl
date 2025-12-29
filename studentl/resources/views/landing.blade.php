<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Filter - اختيار البوابة</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #0f172a; }
        /* تأثير الزجاج والحدود */
        .card-box { 
            background-color: #1e293b; 
            transition: all 0.3s ease;
        }
        /* تأثير التوهج عند تمرير الماوس */
        .card-student:hover { border-color: #2dd4bf; box-shadow: 0 0 20px rgba(45, 212, 191, 0.2); transform: translateY(-5px); }
        .card-admin:hover { border-color: #3b82f6; box-shadow: 0 0 20px rgba(59, 130, 246, 0.2); transform: translateY(-5px); }
    </style>
</head>
<body class="h-screen flex flex-col items-center justify-center p-4">

    <h1 class="text-3xl md:text-4xl font-bold text-white mb-12 text-center">
        مرحباً بك في <span class="text-gray-200">AI Filter</span>
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full max-w-4xl">
        
        <a href="/student" class="card-box card-student border border-slate-700 rounded-3xl p-10 flex flex-col items-center text-center group cursor-pointer">
            <div class="w-20 h-20 bg-slate-800 rounded-full flex items-center justify-center mb-6 group-hover:bg-teal-500/10 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-teal-400" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M11.7 2.805a.75.75 0 01.6 0A60.65 60.65 0 0122.83 8.72a.75.75 0 01-.231 1.337 49.949 49.949 0 00-9.902 3.912l-.003.002-.34.18a.75.75 0 01-.707 0A50.009 50.009 0 007.5 12.174v-.224c0-.131.067-.248.182-.311a54.614 54.614 0 0116.512-4.65.75.75 0 01.356 1.457 53.114 53.114 0 00-16.512 4.65c-.018.01-.034.022-.05.035v.006A60.65 60.65 0 0111.7 2.805z" />
                    <path d="M13.06 15.473a48.45 48.45 0 017.666-3.282c.134 1.414.22 2.843.255 4.285a.75.75 0 01-.46.71 47.878 47.878 0 00-8.105 4.342.75.75 0 01-.832 0 47.877 47.877 0 00-8.104-4.342.75.75 0 01-.461-.71c.035-1.442.121-2.87.255-4.286A48.4 48.4 0 016 13.18v1.27a1.5 1.5 0 001.5 1.5h1.616a1.5 1.5 0 11-3 0V15.5a60.706 60.706 0 01-2.458-1.045 49.96 49.96 0 009.902-3.98z" />
                </svg>
            </div>
            
            <h2 class="text-2xl font-bold text-white mb-3 group-hover:text-teal-400 transition-colors">بوابة الطالب</h2>
            <p class="text-slate-400 leading-relaxed text-sm">
                رفع الملفات، فحص السرقة الأدبية، <br> وتلقي التقارير الذكية.
            </p>
        </a>

        <a href="/admin" class="card-box card-admin border border-slate-700 rounded-3xl p-10 flex flex-col items-center text-center group cursor-pointer">
            <div class="w-20 h-20 bg-slate-800 rounded-full flex items-center justify-center mb-6 group-hover:bg-blue-500/10 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-blue-500" viewBox="0 0 24 24" fill="currentColor">
                    <path fill-rule="evenodd" d="M12.516 2.17a.75.75 0 00-1.032 0 11.209 11.209 0 01-7.877 3.08.75.75 0 00-.722.515A12.74 12.74 0 002.25 9.75c0 5.942 4.064 10.933 9.563 12.348a.749.749 0 00.374 0c5.499-1.415 9.563-6.406 9.563-12.348 0-1.352-.172-2.67-.514-3.903a.75.75 0 00-.722-.515 11.208 11.208 0 01-7.877-3.08zM12 17.25a5.25 5.25 0 100-10.5 5.25 5.25 0 000 10.5z" clip-rule="evenodd" />
                </svg>
            </div>

            <h2 class="text-2xl font-bold text-white mb-3 group-hover:text-blue-500 transition-colors">بوابة المسؤول</h2>
            <p class="text-slate-400 leading-relaxed text-sm">
                إدارة النظام، مراجعة الإحصائيات، <br> والتحكم في صلاحيات المستخدمين.
            </p>
        </a>

    </div>

    <div class="mt-12 text-slate-500 text-sm flex items-center gap-2 cursor-pointer hover:text-white transition-colors">
        <span>العودة للرئيسية</span>
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 transform rotate-180">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
        </svg>
    </div>

</body>
</html>