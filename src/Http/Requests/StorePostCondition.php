<?php

namespace Inovector\Mixpost\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostCondition extends FormRequest
{
    public function rules(): array
    {
        return [
            'post_id' => ['required', 'integer', 'exists:mixpost_posts,id'],
            'metric' => ['required', 'string', 'in:likes,comments,shares'],
            'operator' => ['required', 'string', 'in:>=,<=,=='],
            'value' => ['required', 'integer', 'min:0'],
            'comment_text' => ['required', 'string'],
        ];
    }
}
