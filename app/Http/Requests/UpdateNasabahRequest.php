<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNasabahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // TAMBAHKAN FUNGSI INI
    protected function prepareForValidation()
    {
        if ($this->has('nominal_pinjaman')) {
            $bersih = str_replace(['Rp', '.', ' '], '', $this->nominal_pinjaman);
            $this->merge([
                'nominal_pinjaman' => $bersih,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'nip' => 'required|numeric',
            'nama_lengkap' => 'required|string|max:255',
            'bank_id' => 'required|exists:banks,id',
            // UBAH BARIS INI: Tambahkan pembatas max:500000000
            'nominal_pinjaman' => 'required|numeric|max:500000000',
            'nomor_hp' => 'required|string|max:20',
            'provinsi' => 'required|string',
            'kota_kabupaten' => 'required|string',
            'kecamatan_kelurahan' => 'required|string',
            // Pada update, file biasanya tidak required
            'file_ktp' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048', 
            'foto_nasabah' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'nominal_pinjaman.max' => 'Plafon pinjaman maksimal adalah Rp 500.000.000.',
            'nominal_pinjaman.numeric' => 'Nominal pinjaman harus berupa angka.',
        ];
    }
}