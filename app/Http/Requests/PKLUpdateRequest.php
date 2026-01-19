<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PKLUpdateRequest extends FormRequest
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
            'perusahaan_id' => ['required', 'integer', 'exists:perusahaan,id'],
            'tgl_mulai' => ['required', 'date'],
            'tgl_selesai' => ['required', 'date'],
            'pembimbing_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }
}
