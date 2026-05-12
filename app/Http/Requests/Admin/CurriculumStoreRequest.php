<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CurriculumStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'title'              => ['required', 'string', 'max:255'],
            'grade_id'           => ['required', 'integer', 'exists:grades,id'],
            'description'        => ['nullable', 'string'],
            'thumbnail'          => ['required', 'file', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
            'video_url'          => ['required', 'url', 'max:500'], // mediumTextに合わせて少し長めに許容
            'alway_delivery_flg' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'    => '授業タイトルは、必ず入力してください。',
            'grade_id.required' => '対象となる学年を必ず選択してください。',
            'grade_id.exists'   => '選択された学年が無効です。',
            'thumbnail.required'=> 'サムネイル画像をアップロードしてください。',
            'thumbnail.image'   => '画像ファイルを選択してください。',
            'video_url.required'=> '動画URLを入力してください。',
            'video_url.url'     => '有効なURL形式で入力してください。',
        ];
    }
}