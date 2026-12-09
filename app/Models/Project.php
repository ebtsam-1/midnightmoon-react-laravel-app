<?php

namespace App\Models;

use App\Traits\HasImages;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasImages; 
    protected $guarded = [];

    //Relations
    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function images()
    {
        return $this->morphMany(Image::class, 'imageable')->orderBy('sort_order');
    }
}
