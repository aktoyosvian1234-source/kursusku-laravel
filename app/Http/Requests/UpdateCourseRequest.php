<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $course = $this->route('course');

        return [
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('courses', 'code')->ignore($course),
            ],

            'name' => ['required', 'string', 'min:3', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:1024',
            ],

            'fee' => ['required', 'integer', 'min:0'],
            'quota' => ['required', 'integer', 'between:1,500'],
            'start_date' => ['required', 'date'],
            'status' => ['required', 'in:draft,open,closed'],
        ];
    }

    public function attributes(): array
    {
        return [
            'code' => 'kode kursus',
            'name' => 'nama kursus',
            'description' => 'deskripsi',
            'image' => 'foto kursus',
            'logo' => 'logo kursus',
            'fee' => 'biaya',
            'quota' => 'kuota',
            'start_date' => 'tanggal mulai',
            'status' => 'status',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'string' => ':Attribute harus berupa teks.',
            'integer' => ':Attribute harus berupa angka bulat.',
            'code.unique' => 'Kode kursus sudah dipakai kursus lain.',
            'code.max' => 'Kode kursus maksimal :max karakter.',
            'name.min' => 'Nama kursus minimal :min karakter.',
            'name.max' => 'Nama kursus maksimal :max karakter.',
            'description.max' => 'Deskripsi maksimal :max karakter.',

            'image.image' => 'Foto kursus harus berupa gambar.',
            'image.mimes' => 'Foto kursus harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto kursus maksimal 2 MB.',

            'logo.image' => 'Logo kursus harus berupa gambar.',
            'logo.mimes' => 'Logo kursus harus JPG, JPEG, PNG, atau WEBP.',
            'logo.max' => 'Ukuran logo kursus maksimal 1 MB.',

            'fee.min' => 'Biaya tidak boleh negatif.',
            'quota.between' => 'Kuota harus antara :min sampai :max peserta.',
            'start_date.date' => 'Tanggal mulai bukan tanggal yang valid.',
            'status.in' => 'Status hanya boleh draft, open, atau closed.',
        ];
    }
}
