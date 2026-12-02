<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsClip extends Model
{
    protected $table = 'news_clips';

    protected $fillable = ['headline', 'source_name', 'region_name', 'filed_on', 'scholar_note', 'topic', 'clip'];

    protected $casts = ['filed_on' => 'date', 'scholar_note' => 'boolean'];
}
