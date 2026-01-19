<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LowonganUpdateRequest extends FormRequest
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
            'perusahaan_id' => ['required', 'integer', 'exists:perusahaan,id'],
            'posisi' => ['required', 'string'],
            'deskripsi' => ['required', 'string'],
            'kuota' => ['required', 'integer'],
            'tgl_tutup' => ['required', 'date'],
        ];
    }
}
