<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Chapter extends Model
{
    use HasFactory;
    protected $fillable = [
        'manga_id',
        'chapter_number',
        'title',
        'release_date',
        
    ];


    public function manga():BelongsTo 
    {
        return $this->belongsTo(Manga::class);
    }

}
