<?php

namespace App\Http\Requests;

use App\Models\Disposition;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class UpdateDispositionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $disposition = $this->route('disposition');

        return $disposition instanceof Disposition
            && Gate::allows('update', $disposition);
    }

    public function rules(): array
    {
        return [

            'incoming_letter_id' => [
                'required',
                'exists:incoming_letters,id',
            ],

            'official_id' => [
                'required',
                'exists:officials,id',
            ],

            'recipient_ids' => [
                'required',
                'array',
                'min:1',
            ],

            'recipient_ids.*' => [
                'required',
                'integer',
                'exists:users,id',
                'distinct',
            ],

            'instruction' => [
                'nullable',
                'string',
            ],

            'note' => [
                'nullable',
                'string',
            ],

            'priority' => [
                'required',
                'in:Biasa,Penting,Segera,Rahasia',
            ],

        ];
    }

    public function messages(): array
    {
        return [
            'incoming_letter_id.required' => 'Surat masuk wajib dipilih.',
            'incoming_letter_id.exists' => 'Surat masuk yang dipilih tidak ditemukan.',
            'official_id.required' => 'Pejabat yang mendisposisi wajib dipilih.',
            'official_id.exists' => 'Pejabat yang dipilih tidak ditemukan.',
            'recipient_ids.required' => 'Penerima disposisi wajib dipilih.',
            'recipient_ids.array' => 'Penerima disposisi tidak valid.',
            'recipient_ids.min' => 'Pilih minimal satu penerima disposisi.',
            'recipient_ids.*.exists' => 'Penerima disposisi yang dipilih tidak ditemukan.',
            'recipient_ids.*.distinct' => 'Penerima disposisi tidak boleh duplikat.',
            'priority.required' => 'Prioritas wajib dipilih.',
            'priority.in' => 'Prioritas yang dipilih tidak valid.',
        ];
    }
}