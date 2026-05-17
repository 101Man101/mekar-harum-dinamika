<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNasabahRequest extends FormRequest
{
    /**
     * Tentukan apakah user punya izin melakukan request ini.
     */
    public function authorize(): bool
    {
        return true; // Asumsinya middleware auth sudah berjalan
    }

    /**
     * Hook ini berjalan SEBELUM rules() dieksekusi.
     * Sangat berguna untuk membersihkan format Rupiah dari Frontend.
     */
    protected function prepareForValidation()
    {
        if ($this->has('nominal_pinjaman')) {
            // Hapus kata 'Rp', titik, dan spasi
            $bersih = str_replace(['Rp', '.', ' '], '', $this->nominal_pinjaman);
            
            // Timpa nilai inputan dengan angka yang sudah bersih
            $this->merge([
                'nominal_pinjaman' => $bersih,
            ]);
        }
    }

    /**
     * Aturan validasi yang akan diterapkan ke request.
     */
    public function rules(): array
    {
        return [
            'nip' => 'required|numeric',
            'nama_lengkap' => 'required|string|max:255',
            'bank_id' => 'required|exists:banks,id',
            // Pastikan nominal adalah angka, dan maksimal 500.000.000
            'nominal_pinjaman' => 'required|numeric|max:500000000',
            'nomor_hp' => 'required|string|max:20',
            'provinsi' => 'required|string',
            'kota_kabupaten' => 'required|string',
            'kecamatan_kelurahan' => 'required|string',
            'file_ktp' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048', // Contoh 2MB
            'foto_nasabah' => 'required|file|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    /**
     * Kustomisasi pesan error (Opsional agar berbahasa Indonesia)
     */
    public function messages(): array
    {
        return [
            'nominal_pinjaman.max' => 'Plafon pinjaman maksimal adalah Rp 500.000.000.',
            'nominal_pinjaman.numeric' => 'Nominal pinjaman harus berupa angka.',
        ];
    }
}