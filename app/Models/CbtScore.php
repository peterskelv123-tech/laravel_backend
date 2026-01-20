<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CbtScore extends Model
{
    use HasFactory;
    protected $table = 'cbtscores';
    protected $fillable = [
        'userID',
        'session',
        'term',
        'class',
        'test',
        'test_two',
        'exam',
        'exam_type',
       
    ];
}
