<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scan extends Model
{
    use HasFactory;

    // أضف هذا الجزء (القائمة المسموح بتعبئتها)
    protected $fillable = [
        'student_id',
        'title',
        'word_count',
        'ai_percentage'
    ];
}