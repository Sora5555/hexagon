<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    //
    protected $guarded = [];


    public function Users(){
        return $this->belongsToMany(User::class, "user_game")->withPivot("score");
    }
}
