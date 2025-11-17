<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DisposisiRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'dari' => 'required',
            'kepada' => 'required',
            'tanggal' => 'required|date',
            'isi' => 'required',
            'catatan' => 'required',
        ];
        if ($this->getMethod() == 'POST') {
            $rules += [
                'surat_id' => 'required',
            ];
        }
        return $rules;
    }

}
