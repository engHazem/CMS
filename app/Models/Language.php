<?php

namespace App\Models;

use Database\Factories\LanguageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Language extends Model
{
    /** @use HasFactory<LanguageFactory> */
    use HasFactory;

    protected $table = 'languages';

    protected $fillable = ['name', 'name_ar'];

    public function contents(): HasMany
    {
        return $this->hasMany(Content::class);
    }
}
