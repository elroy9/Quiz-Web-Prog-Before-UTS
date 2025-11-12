<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Article extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'category', 'date', 'image', 'content', 'writer_id'];

    // Relasi: article dimiliki oleh satu writer
    public function writer()
    {
        return $this->belongsTo(Writer::class);
    }
}
