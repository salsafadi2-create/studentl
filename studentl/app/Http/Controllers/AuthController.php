<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash; // لتشفير كلمة المرور
use App\Models\Scan;
use Illuminate\Support\Str;



class AuthController extends Controller
{
    // --- دالة تسجيل طالب جديد ---
   public function registerStudent(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'student_id' => 'required|unique:students',
        'email' => 'required|email|unique:students',
        'password' => 'required|min:6',
    ]);

    Student::create([
        'name' => $request->name,
        'student_id' => $request->student_id,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    // التعديل هنا: التوجيه لصفحة الداشبورد بدلاً من /student فقط
   return redirect('/student')->with('success', 'تم إنشاء الحساب بنجاح! قم بتسجيل الدخول.');
}
    // --- دالة تسجيل مسؤول جديد ---
    public function registerAdmin(Request $request)
    {
        // 1. التحقق من البيانات
        $request->validate([
            'name' => 'required|string|max:255',
            'job_code' => 'required|unique:admins', // الكود الوظيفي لا يتكرر
            'email' => 'required|email|unique:admins',
            'password' => 'required|min:6',
        ]);

        // 2. تخزين البيانات في جدول المسؤولين
        Admin::create([
            'name' => $request->name,
            'job_code' => $request->job_code,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_approved' => false, // افتراضياً غير موافق عليه
        ]);

        // 3. التوجيه بعد النجاح
        return redirect('/admin')->with('success', 'تم إرسال طلبك بنجاح! بانتظار موافقة الإدارة.');
    }
 


public function loginStudent(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $student = Student::where('email', $request->email)->first();

    if ($student && Hash::check($request->password, $student->password)) {
        session(['logged_student_id' => $student->id]);
        return redirect()->route('student.dashboard');
    }

    return back()->with('error', 'خطأ! البريد الإلكتروني أو كلمة المرور غير صحيحة.');
}

public function showDashboard()
{
    if (!session()->has('logged_student_id')) {
        return redirect()->route('student.login');
    }

    $studentId = session('logged_student_id');
    
    // جلب بيانات الطالب
    $student = Student::find($studentId);

    // جلب الفحوصات الخاصة بهذا الطالب فقط (الأحدث أولاً)
    $scans = Scan::where('student_id', $studentId)->latest()->get();

    // إرسال المتغيرين للصفحة
    return view('student-dashboard', compact('student', 'scans'));
}
// 3. دالة تسجيل الخروج
public function logout()
{
    session()->forget('logged_student_id');
    return redirect()->route('student.login');
}


public function processScan(Request $request)
{
    // 1. التحقق من البيانات
 
    // 1. التحقق مع رسائل مخصصة بالعربية
    $request->validate([
        'text_content' => 'required|min:50', // مثلاً الحد الأدنى 50 حرف
    ], [
        'text_content.required' => 'عفواً، لا يمكن ترك مربع النص فارغاً!',
        'text_content.min' => 'النص قصير جداً، يرجى إدخال 50 حرفاً على الأقل للحصول على نتيجة دقيقة.',
    ]);



    // 2. حساب عدد الكلمات (تقريبي)
    $wordCount = str_word_count($request->text_content);
    if ($wordCount == 0) {
        // للعربية أحياناً الدالة السابقة لا تعمل بدقة، نستخدم البديل
        $wordCount = count(explode(' ', $request->text_content));
    }

    // 3. محاكاة نسبة الذكاء الاصطناعي (لاحقاً نربطها بـ API حقيقي)
    // هنا سنعطي رقم عشوائي للتجربة
    $aiScore = rand(0, 100);

    // 4. حفظ البيانات في قاعدة البيانات
    Scan::create([
        'student_id' => session('logged_student_id'),
        'title' => Str::limit($request->text_content, 20), // نأخذ أول 20 حرف كعنوان
        'word_count' => $wordCount,
        'ai_percentage' => $aiScore
    ]);

    // 5. العودة للداشبورد
    return back()->with('success', 'تم تحليل النص بنجاح!');
}
public function deleteScan($id)
{
    // 1. البحث عن الفحص
    $scan = Scan::find($id);

    // 2. التحقق من أن الفحص موجود ويخص الطالب المسجل دخوله حالياً
    if ($scan && $scan->student_id == session('logged_student_id')) {
        $scan->delete();
        return back()->with('success', 'تم حذف السجل بنجاح.');
    }

    // 3. في حال حاول حذف فحص لا يملكه
    return back()->with('error', 'عفواً، لا تملك الصلاحية لحذف هذا العنصر.');
}
// 1. دالة لعرض صفحة الدفع
    public function showSubscriptionPage()
    {
        // نتأكد من هوية الطالب المسجل دخوله
        $studentId = session('logged_student_id');
        $student = Student::find($studentId);

        // نأخذه إلى ملف العرض الذي أنشأناه في الخطوة الأولى
        return view('student.payment', compact('student'));
    }

    // 2. دالة لمعالجة عملية الدفع (وهمية حالياً)
    public function processSubscription(Request $request)
    {
        // التحقق من المدخلات
        $request->validate([
            'card_name' => 'required',
            'card_number' => 'required',
        ]);

        // (هنا يفترض أن يكون كود الدفع الحقيقي)

        // إعادة الطالب للوحة التحكم مع رسالة نجاح
        return redirect()->route('student.dashboard')->with('success', 'مبروك! تم تفعيل اشتراكك الاحترافي بنجاح.');
    }

}