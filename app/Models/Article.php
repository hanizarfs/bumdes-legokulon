<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;

    protected $fillable = ['judul', 'konten', 'gambar', 'slug'];

    // Auto set slug dari judul
    // protected static function boot()
    // {
    //     parent::boot();

    //     static::creating(function ($artikel) {
    //         $artikel->slug = Str::slug($artikel->judul);
    //     });
    // }
}
