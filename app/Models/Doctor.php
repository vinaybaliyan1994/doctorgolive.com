<?php

namespace App\Models;

use App\Models\Post;
use App\Models\Category;
use App\Models\Location;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Doctor extends Model
{
    use HasFactory;

    protected $table = 'doctors';

    protected $fillable = [
       'uuid', 'title', 'slug', 'hospital_name', 'category_id', 'category', 'location_id', 'location', 'map', 'experience', 'amount', 'website','qualification', 'language', 'phone', 'email', 'address', 'city', 'state', 'pincode', 'included', 'excluded', 'details', 'images', 'status', 'created_by', 'home', 'header', 'is_top','footer', 'meta_title', 'meta_description', 'meta_keyword', 'meta_tag', 'deleted_at', 'created_at', 'updated_at'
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


    public function category()
    {
        return $this->hasOne(Post::class, 'id', 'category_id')->where('post_type', 'doctor-category');
    }
    public function location()
    {
        return $this->hasOne(Post::class, 'id', 'location_id')->where('post_type', 'location');
    }
    public function speciality()
    {
        return $this->hasOne(Post::class, 'id', 'category_id')->where('post_type', 'doctor-category');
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
