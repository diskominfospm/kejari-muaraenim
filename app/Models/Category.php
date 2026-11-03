<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['image', 'name', 'slug'];

    public function beritas()
    {
        return $this->hasMany(Berita::class);
    }

    protected static function boot()
    {
        parent::boot();

        // generate slug before saving
        static::saving(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }
}
