<?php

namespace App\Models;

use App\Models\Role;
use Illuminate\Support\Str;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $table = 'admin_users';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'profile',
        'user_name',
        'profile',
        'academic_id',
        'industry_id',
        'uuid',
        'email',
        'password',
        'Aryan@003',
        'mobile',
        'role_id',
        'password_changed_at',
        'last_login',
        'device',
        'last_login_ip',
        'status',
        'created_by                                 '
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    public function role()
    {
        return $this->hasOne(Role::class, 'id', 'role_id');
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
