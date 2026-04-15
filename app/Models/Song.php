<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    //
    protected $guarded = [];


    public function Users(){
        return $this->belongsToMany(User::class, "user_song")->withPivot("score");
    }
}
