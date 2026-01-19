<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SuratBKUpdateRequest extends FormRequest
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
            'siswa_id' => ['required', 'integer', 'exists:siswa,id'],
            'tanggal' => ['required', 'date'],
            'perihal' => ['required', 'string'],
            'isi' => ['required', 'string'],
            'bk_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }
}
