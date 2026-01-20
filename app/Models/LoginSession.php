<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoginSession extends Model
{
    use HasFactory;
    protected $table = 'loginsession'; 
    protected $fillable = [
        'user_id',
        'ip_address',
        'user_agent',
        'browser_name',
        'status'
    ];
}
