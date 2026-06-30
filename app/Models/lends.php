<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class lends extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'lends';

    protected $fillable = [
        'user_id',
        'book_id',
        'start_date',
        'end_date',
        'lends_status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id', 'id');
    }
}
