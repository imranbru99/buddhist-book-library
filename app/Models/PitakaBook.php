<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PitakaBook extends Model
{
    protected $table = 'pitaka_books';

    protected $fillable = ['book_title', 'tradition', 'translator', 'borrowed_on', 'borrower', 'returned', 'note'];

    protected $casts = ['borrowed_on' => 'date', 'returned' => 'boolean'];
}
