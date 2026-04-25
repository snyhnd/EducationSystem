<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // BelongsTo を使うために追加

class DeliveryTime extends Model
{
    use HasFactory;

    /**
     * 一括代入を許可するカラムを設定
     */
    protected $fillable = [
        'curriculums_id', // 外部キー
        'delivery_from',
        'delivery_to',
    ];

    /**
     * この配信期間が紐づくカリキュラムを取得
     */
    public function curriculum(): BelongsTo
    {
        return $this->belongsTo(Curriculum::class, 'curriculums_id');
    }
}
