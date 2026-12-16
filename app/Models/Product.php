<?php

namespace App\Models;

use App\Traits\HasImages;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Product extends Model
{
    use HasImages; 
    protected $guarded = [];

    protected $casts = [
    'specifications' => 'array', // or AsArrayObject::class if you need dirty-tracking on nested writes
    ];


    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
