<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('scans', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('student_id'); // لربط الفحص بالطالب
        $table->string('title'); // عنوان الملف أو بداية النص
        $table->integer('word_count'); // عدد الكلمات
        $table->integer('ai_percentage'); // نسبة الذكاء الاصطناعي
        $table->timestamps();

        // الربط الفعلي
        $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scans');
    }
};
