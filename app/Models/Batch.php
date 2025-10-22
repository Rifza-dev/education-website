<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    protected $fillable = ['class_name'];
    public function books()
    {
        return $this->hasMany(Book::class, 'class_id');
    }

}
