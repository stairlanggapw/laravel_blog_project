<?php

namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'image',
        'body'
    ];

    public function Users() {
        return $this->belongsTo(User::class);
    }

    public function Categories() {
        return $this->belongsTo(Category::class);
    }
}
