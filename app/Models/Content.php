<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    protected $table = "contents";
     protected $fillable = ["name","name_ar","description","description_ar","translated_id","language_id"];

    
}
