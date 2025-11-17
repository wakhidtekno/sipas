<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


class StatusRequest extends FormRequest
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
                'nama' => 'required|unique:statuses',
            ];
            if (auth()->user()->role == 'admin') {
                unset($rules['role']);
            }
        }

        if ($this->getMethod() == 'PUT') {
            $rules += [
                'nama' => "required|unique:statuses,nama,{$this->id}",
            ];
            if (auth()->user()->role == 'admin') {
                unset($rules['role']);
            }
        }

        return $rules;
    }
}
