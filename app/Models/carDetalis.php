<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class carDetalis extends Model
{
    use HasFactory, HasApiTokens, Notifiable;


    protected $table = 'car_detalis';


    protected $fillable = [
        'user_id',
        'address',
        'address_type',
        'make',
        'model',
        'vehicle_type',
        'service_area',
        'ots_package',
        'ots_extra',
        'date',
        'time',
        'total_price',
        'promo_code',
        'new_total_price',
        'activity',
        'status',
        'clientBookingId',
        'appointmentTypeID',
        'datetime',
        'reason'
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cardDetail()
    {
        return $this->hasOne(CardDetails::class, 'carDetails_id');
    }
}