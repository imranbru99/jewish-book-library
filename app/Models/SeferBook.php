<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeferBook extends Model
{
    protected $table = 'sefer_books';

    protected $fillable = ['book_title', 'author_name', 'subject_name', 'borrowed_on', 'borrower', 'returned', 'note'];

    protected $casts = ['borrowed_on' => 'date', 'returned' => 'boolean'];
}
