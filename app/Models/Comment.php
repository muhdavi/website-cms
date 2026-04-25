<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = [
        'post_id', 'name', 'email', 'comment',
    ];

    public function createAt(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => Carbon::locale('id')->parse($value)->translatedFormat('l, d F Y'),
        );
    }
}
