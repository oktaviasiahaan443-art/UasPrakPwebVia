<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LapanganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'nama_lapangan' => 'required|string|max:255',
            'harga_per_jam' => 'required|numeric|min:0',
        ];

        // Jika method adalah POST (create) atau PUT/PATCH (update)
        if ($this->isMethod('POST') || $this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['foto_lapangan'] = 'nullable|image|mimes:jpeg,png,jpg|max:2048';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'nama_lapangan.required' => 'Nama lapangan wajib diisi',
            'nama_lapangan.string' => 'Nama lapangan harus berupa teks',
            'nama_lapangan.max' => 'Nama lapangan maksimal 255 karakter',
            'harga_per_jam.required' => 'Harga per jam wajib diisi',
            'harga_per_jam.numeric' => 'Harga harus berupa angka',
            'harga_per_jam.min' => 'Harga tidak boleh negatif',
            'foto_lapangan.image' => 'File harus berupa gambar',
            'foto_lapangan.mimes' => 'Format gambar harus JPG, PNG, atau JPEG',
            'foto_lapangan.max' => 'Ukuran gambar maksimal 2MB',
        ];
    }
}