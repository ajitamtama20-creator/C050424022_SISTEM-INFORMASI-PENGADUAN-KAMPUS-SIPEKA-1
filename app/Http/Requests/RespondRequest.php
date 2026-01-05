<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RespondRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'response' => 'required|string',
            'status' => 'nullable|in:Pending,Proses,Selesai',
        ];
    }
}
