<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BooksPulse extends Model
{
    protected $table = 'books_pulses';

    protected $fillable = ['month', 'cash', 'unpaid', 'question'];

    protected $casts = ['cash' => 'decimal:2', 'unpaid' => 'decimal:2'];
}
