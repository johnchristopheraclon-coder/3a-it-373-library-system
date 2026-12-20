<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'author', 'year', 'isbn', 'description', 'cover', 'category_id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function borrowRequests()
    {
        return $this->hasMany(BorrowRequest::class);
    }

    public function activeLoan()
    {
        return $this->hasOne(BorrowRequest::class)->where('status', 'approved');
    }

    public function isAvailable(): bool
    {
        return $this->activeLoan === null;
    }
}