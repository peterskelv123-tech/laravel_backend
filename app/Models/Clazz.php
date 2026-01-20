<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clazz extends Model
{
    use HasFactory;

    protected $table = 'class';


    public function promotedStudents()
    {
        return $this->hasMany(PromotedStudent::class);
    }

    

}
