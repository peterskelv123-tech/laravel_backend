<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $table = 'subjects';

    // In Promotedstudent model
    public function studentScores()
    {
        return $this->hasMany(ExamRecord::class);
    }
}
