<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


class JenisRequest extends FormRequest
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
            'keterangan' => 'required',

        ];

        if ($this->getMethod() == 'POST') {
            $rules += [
                'kode' => 'required|alpha_dash|unique:jenis',
                'nama' => 'required|unique:jenis',
            ];
            if (auth()->user()->role == 'admin') {
                unset($rules['role']);
            }
        }

        if ($this->getMethod() == 'PUT') {
            $rules += [
                'kode' => "required|alpha_dash|unique:jenis,kode,{$this->id}",
                'nama' => "required|unique:jenis,nama,{$this->id}",
            ];
            if (auth()->user()->role == 'admin') {
                unset($rules['role']);
            }
        }

        return $rules;
    }
}
