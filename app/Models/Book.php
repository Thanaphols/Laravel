<?php

namespace App\Models;

use App\Models\categorys;
use App\Models\lends;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; 

class Book extends Model
{
    use HasFactory, SoftDeletes; 

    protected $table = 'books';
    protected $fillable = [
        'book_name',
        'year',
        'category_id',
        'image_path',
    ];

    protected $appends = ['status'];

    public function category()
    {
        return $this->belongsTo(categorys::class, 'category_id', 'id');
    }

    public function lends()
    {
        return $this->hasMany(lends::class, 'book_id', 'id');
    }

    public function getStatusAttribute()
    {
        $isBorrowed = $this->lends()->where('lends_status', 'borrowed')->exists();
        return $isBorrowed ? 'borrowed' : 'available';
    }
}