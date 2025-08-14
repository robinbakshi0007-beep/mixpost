<?php

namespace Inovector\Mixpost\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostCondition extends FormRequest
{
    public function rules(): array
    {
        return [
            'metric' => ['sometimes', 'string', 'in:likes,comments,shares'],
            'operator' => ['sometimes', 'string', 'in:>=,<=,=='],
            'value' => ['sometimes', 'integer', 'min:0'],
            'comment_text' => ['sometimes', 'string'],
        ];
    }
}
