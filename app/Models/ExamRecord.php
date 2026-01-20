<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamRecord extends Model
{
    use HasFactory;

    protected $table ='studentscores';
    protected $fillable = ['userID', 'session', 'term', 'class', 'subject', 'test', 'test_two', 'exam'];

    public function subjects()
    {
        return $this->belongsTo(Subject::class, 'subject');
    }

    public function students()
    {
        return $this->belongsTo(Student::class, 'userID', 'id');
    }

    public function clazz()
    {
        return $this->belongsTo(Clazz::class, 'class');
    }

    public function sessions()
    {
        return $this->belongsTo(Session::class, 'session');
    }
    public function terms()
    {
        return $this->belongsTo(Term::class, 'term');
    }

}

