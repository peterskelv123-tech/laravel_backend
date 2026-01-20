<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CBT extends Model
{
    use HasFactory;
    protected $table = 'questionbank';
    protected $fillable = [ 'term',
    'exam_type',
    'class',
    'subject',
    'session',
    'noteID',
    'question',
    'optionA',
    'optionB',
    'optionC',
    'optionD',
    'answer',];
}
