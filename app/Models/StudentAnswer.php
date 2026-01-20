<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentAnswer extends Model
{
    use HasFactory;
    protected $table = 'studentanswers';
    protected $fillable = [
        'userID',
        'quesid',
        'studentAnswer',
        'answer',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'userID', 'id');
    }
    public function question()
    {
        return $this->belongsTo(CBT::class, 'quesid', 'id');
    }
}
