<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReservasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lapangan_id' => 'required|exists:lapangans,id',
            'tanggal_reservasi' => 'required|date|after_or_equal:today',
            'jam_mulai' => 'required|date_format:H:i',
            'durasi' => 'required|integer|min:1|max:24',
            'bukti_transfer' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'lapangan_id.required' => 'Silakan pilih lapangan',
            'lapangan_id.exists' => 'Lapangan yang dipilih tidak valid',
            'tanggal_reservasi.required' => 'Tanggal reservasi wajib diisi',
            'tanggal_reservasi.date' => 'Format tanggal tidak valid',
            'tanggal_reservasi.after_or_equal' => 'Tanggal reservasi tidak boleh sebelum hari ini',
            'jam_mulai.required' => 'Jam mulai wajib diisi',
            'jam_mulai.date_format' => 'Format jam tidak valid (HH:MM)',
            'durasi.required' => 'Durasi wajib diisi',
            'durasi.integer' => 'Durasi harus berupa angka',
            'durasi.min' => 'Durasi minimal 1 jam',
            'durasi.max' => 'Durasi maksimal 24 jam',
            'bukti_transfer.image' => 'File harus berupa gambar',
            'bukti_transfer.mimes' => 'Format gambar harus JPG, PNG, atau JPEG',
            'bukti_transfer.max' => 'Ukuran gambar maksimal 2MB',
        ];
    }
}