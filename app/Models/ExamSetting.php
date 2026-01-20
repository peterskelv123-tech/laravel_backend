<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamSetting extends Model
{
    use HasFactory;
    protected $table = 'exam_settings';
    protected $fillable = [
        'session',
        'class',
        'term',
        'subject',
        'exam_type',
        'start_time',
        'end_time',
       
    ];

    public function subjects(){

        return $this->belongsTo(Subject::class, 'subject', 'id');
    }
}
