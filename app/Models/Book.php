<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = ['name', 'class_id','icon'];
    public function chapters()
    {
        return $this->hasMany(Chapter::class);
    }
    public function tests()
    {
        return $this->hasMany(Test::class);
    }
    public function class()
    {
    return $this->belongsTo(Batch::class, 'class_id');
    }




}
