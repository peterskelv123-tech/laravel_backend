<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Elearning extends Model
{
    use HasFactory;
    protected $table ='enote';
    protected $fillable = ['term', 'class', 'subject', 'note', 'topic', 'video', 'pdf_path', 'noteid'];

    public function subjects(){

        return $this->belongsTo(Subject::class, 'subject', 'id');
    }
}


