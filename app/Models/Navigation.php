<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Navigation extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_menu',
        'slug',
        'parent_id',
        'keterangan',
        'status_menu',
        'is_active',
    ];

    /**
     * Relasi ke submenu (children).
     */
    public function children()
    {
        return $this->hasMany(Navigation::class, 'parent_id');
    }

    /**
     * Relasi ke menu induk (parent).
     */
    public function parent()
    {
        return $this->belongsTo(Navigation::class, 'parent_id');
    }

    /**
     * Generate slug otomatis jika tidak diisi.
     */
    public static function boot()
    {
        parent::boot();

        static::creating(function ($navigation) {
            if (empty($navigation->slug)) {
                $navigation->slug = Str::slug($navigation->nama_menu);
            }
        });
    }
}
