<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    // This allows us to save these fields to the database
    protected $fillable = ['title', 'content', 'user_id'];

    // Optional: This tells the Article that it belongs to a User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}