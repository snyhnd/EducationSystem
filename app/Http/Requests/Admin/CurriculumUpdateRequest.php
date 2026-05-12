<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CurriculumUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'              => ['required', 'string', 'max:255'],
            'grade_id'           => ['required', 'integer', Rule::exists('grades', 'id')],
            'description'        => ['nullable', 'string'],
            'thumbnail'          => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg', 'max:2048'], // 更新は任意
            'video_url'          => ['required', 'url', 'max:500'],
            'alway_delivery_flg' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        // StoreRequestと同じメッセージを使うなら、ここでも定義します
        return [
            'title.required'    => '授業タイトルは、必ず入力してください。',
            'video_url.required'=> '動画URLを入力してください。',
        ];
    }
}