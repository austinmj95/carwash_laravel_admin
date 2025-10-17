<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
class Packages extends Model
{
    use HasFactory,HasApiTokens, Notifiable;


    protected $table='packages';
    
    
    protected $fillable = [
        'user_id',
        'ots_package',
        'ots_extra',
        'date',
        'time',
        'total_price',
        'promo_code',
        'new_total_price',


    ];}
