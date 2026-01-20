<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clearance extends Model
{
    use HasFactory;
    

    protected $table = 'clearance';
    protected $fillable = ['userID', 'session', 'term', 'class'];

}
