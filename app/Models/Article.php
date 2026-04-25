<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    /**
     * 一括代入を許可するカラムを設定
     */
    use HasFactory;
    protected $fillable = ['title','posted_data','article_contents'];
}
