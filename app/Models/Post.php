<?php

namespace App\Models;

use App\Models\Doctor;
use App\Models\Comment;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes;

    protected $table = 'posts';
    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'uuid',
        'title',
        'slug',
        'post_type',
        'short_description',
        'details',
        'thumbnail',
        'meta_title',
        'meta_description',
        'meta_keyword',
        'created_by',
        'updated_by',
        'home',
        'header',
        'footer',
        'category_ids',
        'tag_ids',
        'model_id',
        'views',
        'status',
        'deleted_at',
        'created_at',
        'updated_at'
    ];

    function categoryDoctors()
    {
        return $this->hasMany(Doctor::class, 'category_id', 'id');
    }
    function locationDoctors()
    {
        return $this->hasMany(Doctor::class, 'category_id', 'id');
    }
    public function comments()
    {
        return $this->hasMany(Comment::class, 'post_id', 'id');
    }
    protected $casts = [
        'meta_keyword' => 'array',
        'home' => 'boolean',
        'header' => 'boolean',
        'footer' => 'boolean',
        'status' => 'boolean'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = Str::uuid()->toString();
            }
        });
    }
}
