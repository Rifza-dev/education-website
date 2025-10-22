<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 'book_id', 'chapter_id', 'question',
        'question_type', 'correct_answer', 'importance_level'
    ];

    public function options()
    {
        return $this->hasMany(Option::class);
    }

    public function tests()
    {
        return $this->belongsToMany(Test::class);
    }

    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }

}

