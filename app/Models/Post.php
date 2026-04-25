<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'category_id', 'user_id', 'content', 'image', 'description',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function image(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => asset('storage/posts/'.$value),
        );
    }

    public function createAt(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => Carbon::locale('id')->parse($value)->translatedFormat('l, d F Y'),
        );
    }

    public function updateAt(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => Carbon::locale('id')->parse($value)->translatedFormat('l, d F Y'),
        );
    }
}
