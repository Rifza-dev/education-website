<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    protected $fillable = ['name', 'teacher_id', 'book_id', 'class_id'];

    public function questions()
    {
        return $this->belongsToMany(Question::class);
    }
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

}
