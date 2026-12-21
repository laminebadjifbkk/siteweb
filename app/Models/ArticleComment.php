<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticleComment extends Model
{
    protected $fillable = ['article_id', 'name', 'email', 'content'];

    protected $casts = ['approved' => 'boolean'];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}
