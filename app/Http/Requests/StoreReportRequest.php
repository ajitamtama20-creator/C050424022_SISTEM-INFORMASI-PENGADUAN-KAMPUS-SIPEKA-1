<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReportRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'nim' => 'required|string|max:50',
            'category' => 'required|string|max:100',
            'content' => 'required|string',
            'photo' => 'nullable|image|max:5120',
        ];
    }
}
