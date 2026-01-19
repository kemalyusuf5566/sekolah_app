<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KelaUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string'],
            'jurusan' => ['required', 'string'],
            'tingkat' => ['required', 'string'],
            'walikelas_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }
}
