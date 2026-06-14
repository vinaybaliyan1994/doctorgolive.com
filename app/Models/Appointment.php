<?php

namespace App\Models;

use App\Models\Doctor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Appointment extends Model
{
    use HasFactory;
    protected $fillable = ['doctor_id', 'name', 'email', 'phone', 'appointment_date', 'appointment_time', 'message','page_url', 'status'];
    function doctor()
    {
        return $this->hasOne(Doctor::class,'id','doctor_id');
    }
}
