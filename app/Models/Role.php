<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;


class Role extends Model
{
    // use SoftDeletes;
    protected $table = 'admin_user_role';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'role',
        'uuid',
        'additional_info',
        'permission',
        'created_by',
        'updated_by',
        'status',
        'deleted_at'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [];

    // public function customer()
    // {
    //     return $this->hasOne('App\Models\Customer', 'id', 'customer_id');
    // }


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
