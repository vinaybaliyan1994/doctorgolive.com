<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Enquiry extends Model
{
    use HasFactory;
    protected $table = 'enquiries';
    protected $fillable = ['uuid', 'name', 'email', 'phone', 'enq_message', 'subject', 'page_url', 'type', 'status'];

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
