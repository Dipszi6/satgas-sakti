<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'kategori' => ['required', Rule::in(config('satgas.kategori'))],
            'subjek' => ['required', 'string', 'max:150'],
            'tanggal_kejadian' => ['nullable', 'date', 'before_or_equal:today'],
            'kronologi' => ['required', 'string', 'min:20', 'max:10000'],

            'bukti' => ['nullable', 'array', 'max:5'],
            'bukti.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'], 

            'consent' => ['accepted'],
        ];
    }

    public function attributes(): array
    {
        return [
            'kategori' => 'kategori kejadian',
            'subjek' => 'subjek laporan',
            'tanggal_kejadian' => 'waktu kejadian',
            'kronologi' => 'kronologi kejadian',
            'bukti.*' => 'berkas bukti',
        ];
    }

    public function messages(): array
    {
        return [
            'consent.accepted' => 'Anda harus menyetujui pemrosesan data sebelum mengirim laporan.',
            'bukti.*.mimes' => 'Berkas bukti harus berformat JPG, PNG, atau PDF.',
            'bukti.*.max' => 'Ukuran tiap berkas bukti maksimal 5 MB.',
        ];
    }
}