<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SuratRequest extends FormRequest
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
            'perihal' => 'required',
            'lampiran' => 'required|numeric',
            'tanggal_surat' => 'required|date',
            'tanggal_diterima' => 'date',
            'uraian' => '',
            'tipe' => 'required|in:surat masuk,surat keluar',
            'jangkauan' => 'required|in:internal,eksternal',
            'jenis_id' => 'required|numeric',
            'sifat_id' => 'required|numeric',
            'status_id' => 'required|numeric',
            'visibility' => 'required|in:public,private',


        ];

        if ($this->getMethod() == 'POST') {
            $rules += [
                'nomor_surat' => 'required|unique:surats',
                'file' => 'required|file|mimes:pdf'
            ];
        }

        if ($this->getMethod() == 'PUT') {
            $rules += [
                'nomor_surat' => "required|unique:surats,nomor_surat,{$this->id}",
                'file' =>  'file|mimes:pdf'

            ];
        }

        return $rules;
    }


}
