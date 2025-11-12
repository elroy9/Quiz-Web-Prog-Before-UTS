<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Writer extends Model
{
    // use HasFactory;

    protected $fillable = ['name', 'image', 'description'];

    // Relasi: satu writer punya banyak article
    public function articles()
    {
        return $this->hasMany(Article::class);
    }
}
