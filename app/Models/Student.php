<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Student extends Authenticatable
{
    use HasFactory;
    protected $table = 'studentusers';
    protected $primaryKey = 'id';
    protected $fillable = [
        'surname',
        'firstName',
        'otherName',
        'admissionNo',
        'email',
        'password',
        'class',
        'status',
        'passport',
    ];

    // In Promotedstudent model
    public function promotedStudents()
    {
        return $this->hasMany(PromotedStudent::class, 'userID', 'id');
    }

    public function studentScores()
    {
        return $this->hasMany(ExamRecord::class, 'userID', 'id');
    }

   public function clazz()
    {
        return $this->belongsTo(Clazz::class, 'class');
    }

    

    

}
