<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DoctorEnquiry extends Model
{
    use HasFactory;
    protected $table = 'doctor_enquiries';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['name', 'email', 'phone', 'ticket_type', 'adult', 'child', 'check_in', 'message', 'page_url'];


    function doctors(){
        return $this->hasMany(Doctor::class,'location_id','id');
    }

    // Define the primary key if it's not 'id'
    protected $primaryKey = 'uuid';

    // Specify that the primary key is not incrementing (if using UUID)
    public $incrementing = false;

    // Specify the primary key type (if using UUID)
    protected $keyType = 'string';

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // Check if the UUID field is not already set (optional)
            if (empty($model->uuid)) {
                $model->uuid = Str::uuid()->toString();
            }
        });
    }
}
