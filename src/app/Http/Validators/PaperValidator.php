<?php

namespace App\Http\Validators;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PaperValidator
{
    public function htmlCreateValidation(Request $request): \Illuminate\Validation\Validator
    {
        return Validator::make(
            $request->all(),
            [
                'title' => [
                    'required',
                    'string',
                    'max:255',
                ],
                'editor_content' => [
                    'required',
                    'string',
                ],

            ], [
                'title.required' => '必須です',
                'editor_content.required' => '必須です',
            ]
        )->after(function (\Illuminate\Contracts\Validation\Validator $validator) use ($request) {
            $params = $validator->getData();
            $editor_content = $params['editor_content'] ?? null;
            if ($editor_content) {
                $content = strip_tags($params['editor_content']);
                if ($content === "" || $content === null) {
                    $validator->errors()->add('editor_content', 'テキストを入力してください。画像のみや空では登録できません。');
                }
            }
        });
    }

    public function htmlUpdateValidation(Request $request): \Illuminate\Validation\Validator
    {
        return Validator::make(
            $request->all(),
            [
                'title' => [
                    'required',
                    'string',
                    'max:255',
                ],
                'editor_content' => [
                    'required',
                    'string',
                ],

            ], [
                'title.required' => '必須です',
                'editor_content.required' => '必須です',
            ]
        )->after(function (\Illuminate\Contracts\Validation\Validator $validator) use ($request) {
            $params = $validator->getData();
            $editor_content = $params['editor_content'] ?? null;
            if ($editor_content) {
                $content = strip_tags($params['editor_content']);
                if ($content === "" || $content === null) {
                    $validator->errors()->add('editor_content', 'テキストを入力してください。画像のみや空では登録できません。');
                }
            }
        });
    }

    public function uploadImageFileValidation(Request $request): \Illuminate\Validation\Validator
    {
        return Validator::make($request->all(), [
            'image_file' => [
                'file',
                'mimes:jpeg,png,jpg',
                // 'max:2048',
                'required',
            ],
        ],[
            'image_file.file' => 'ファイル形式を確認してください。',
            'image_file.mimes' => 'アップロードできるのは,jpeg,png,jpgです',
            'image_file.max' => '2MBまでです。',
            'image_file.required' => '必須です。',
        ]);
    }

    public function uploadImageUrlValidation(Request $request): \Illuminate\Validation\Validator
    {
        return Validator::make($request->all(), [
            'image_url' => [
                'string',
                'required',
            ],
        ],[
            'image_url.string' => '文字列で入力してください。',
            'image_url.required' => '必須です。',
        ]);
    }
}