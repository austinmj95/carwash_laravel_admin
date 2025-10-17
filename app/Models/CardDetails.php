<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class CardDetails extends Model
{
    use HasFactory, HasApiTokens, Notifiable;


    protected $table = 'card_detalis';


    protected $fillable = [
        'user_id',
        'carDetails_id',
        'card_number',
        'card_holder_name',
        'expiry_date',
        'token'
    ];

    public function carDetail()
    {
        return $this->belongsTo(carDetalis::class);
    }
}