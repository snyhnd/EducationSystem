<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // HasMany を使うために追加

class Grade extends Model
{
    use HasFactory;
    //将来的な拡張と一応セキュリティのために定義
    protected $fillable = ['name'];

    /**
     * 学年に紐づくカリキュラムを複数取得
     */
    public function curriculums(): HasMany
    {
        return $this->hasMany(Curriculum::class, 'grade_id');
    }
}
