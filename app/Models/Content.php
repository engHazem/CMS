<?php

namespace App\Models;

use Database\Factories\ContentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Content extends Model
{
    /** @use HasFactory<ContentFactory> */
    use HasFactory;

    protected $table = 'contents';

    protected $fillable = ['name', 'name_ar', 'description', 'description_ar', 'translated_id', 'language_id'];

    public function language()
    {
        return $this->belongsTo(Language::class);
    }
}
