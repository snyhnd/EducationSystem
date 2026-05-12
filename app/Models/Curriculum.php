<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // BelongsTo を使うために追加
use Illuminate\Database\Eloquent\Relations\HasMany;   // HasMany を使うために追加

class Curriculum extends Model
{
    use HasFactory;

    // テーブルを探す際にcurriculumsを使うように明示(テーブル名がモデルの想定と異なるため対策)
    protected $table = 'curriculums';

    /**
     * 一括代入を許可するカラムを設定
     */
    protected $fillable = [
        'grade_id',
        'title',
        'description',
        'thumbnail',
        'video_url',
        'alway_delivery_flg',
    ];

    /**
     * このカリキュラムが属する学年を取得
     */
    public function grade(): BelongsTo
    {
        return $this->belongsTo(Grade::class, 'grade_id');
    }

    /**
     * このカリキュラムに紐づく配信期間を複数取得
     */
    public function deliveryTimes(): HasMany
    {
        return $this->hasMany(DeliveryTime::class, 'curriculums_id'); 
    }
}
