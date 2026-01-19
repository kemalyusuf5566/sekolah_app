<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AlumnusUpdateRequest extends FormRequest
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
            'tahun_lulus' => ['required'],
            'status' => ['required', 'in:bekerja,kuliah,wirausaha,belum_bekerja'],
            'perusahaan' => ['nullable', 'string'],
            'jabatan' => ['nullable', 'string'],
        ];
    }
}
