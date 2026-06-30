<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class categorys extends Model
{
    use HasFactory,softDeletes;
    protected $fillable = [
        'category_name',
    ];
    public function books()
    {
        return $this->hasMany(Book::class, 'category_id', 'id');
    }
}
