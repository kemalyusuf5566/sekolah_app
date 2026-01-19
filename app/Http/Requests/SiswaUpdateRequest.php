<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SiswaUpdateRequest extends FormRequest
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
            'nis' => ['required', 'string', 'unique:siswas,nis'],
            'nama' => ['required', 'string'],
            'jk' => ['required', 'in:L,P'],
            'kelas_id' => ['required', 'integer', 'exists:kelas,id'],
            'alamat' => ['required', 'string'],
            'no_hp' => ['required', 'string'],
        ];
    }
}
