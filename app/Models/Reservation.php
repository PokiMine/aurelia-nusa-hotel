<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
    'user_id',
    'room',
    'check_in',
    'check_out',
    'guests',
    'status',
];
    
    use HasFactory;
}
