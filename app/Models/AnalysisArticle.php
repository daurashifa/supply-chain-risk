<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnalysisArticle extends Model
{
    protected $fillable = [
        'title',
        'category',
        'summary',
        'content',
        'author',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];
}