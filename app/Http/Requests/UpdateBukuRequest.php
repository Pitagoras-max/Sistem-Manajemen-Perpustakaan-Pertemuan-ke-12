<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Rules\KodeBukuFormat;

class UpdateBukuRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Get buku ID from route parameter
        $bukuId      = $this->route('buku');
        $tahunTerbit = $this->input('tahun_terbit');

        return [
            'kode_buku'    => ['required', 'string', 'max:20', 'unique:buku,kode_buku,' . $bukuId, new KodeBukuFormat],
            'judul'        => 'required|string|max:200',
            'kategori'     => 'required|in:Programming,Database,Web Design,Networking,Data Science',
            'pengarang'    => 'required|string|max:100',
            'penerbit'     => 'required|string|max:100',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'isbn'         => 'nullable|string|max:20',
            'harga'        => 'required|numeric|min:0',
            // Conditional: jika tahun terbit < 2000, stok maksimal 5
            'stok'         => [
                'required',
                'integer',
                'min:0',
                function ($attribute, $value, $fail) use ($tahunTerbit) {
                    if ($tahunTerbit && (int) $tahunTerbit < 2000 && (int) $value > 5) {
                        $fail('Stok buku terbitan sebelum tahun 2000 maksimal adalah 5 eksemplar.');
                    }
                },
            ],
            'deskripsi'    => 'nullable|string',
            // Conditional: jika kategori Programming, bahasa harus Inggris
            'bahasa'       => [
                'required',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    if ($this->input('kategori') === 'Programming' && $value !== 'Inggris') {
                        $fail('Buku dengan kategori Programming wajib menggunakan bahasa Inggris.');
                    }
                },
            ],
        ];
    }

    /**
     * Custom error messages dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'kode_buku.required'    => 'Kode buku wajib diisi.',
            'kode_buku.unique'      => 'Kode buku tersebut sudah digunakan, silakan gunakan kode lain.',
            'kode_buku.max'         => 'Kode buku maksimal 20 karakter.',
            'judul.required'        => 'Judul buku wajib diisi.',
            'judul.max'             => 'Judul buku maksimal 200 karakter.',
            'kategori.required'     => 'Kategori buku wajib dipilih.',
            'kategori.in'           => 'Kategori yang dipilih tidak valid. Pilih salah satu kategori yang tersedia.',
            'pengarang.required'    => 'Nama pengarang wajib diisi.',
            'pengarang.max'         => 'Nama pengarang maksimal 100 karakter.',
            'penerbit.required'     => 'Nama penerbit wajib diisi.',
            'penerbit.max'          => 'Nama penerbit maksimal 100 karakter.',
            'tahun_terbit.required' => 'Tahun terbit wajib diisi.',
            'tahun_terbit.integer'  => 'Tahun terbit harus berupa angka.',
            'tahun_terbit.min'      => 'Tahun terbit tidak valid, minimal tahun 1900.',
            'tahun_terbit.max'      => 'Tahun terbit tidak boleh melebihi tahun sekarang.',
            'isbn.max'              => 'ISBN maksimal 20 karakter.',
            'harga.required'        => 'Harga buku wajib diisi.',
            'harga.numeric'         => 'Harga buku harus berupa angka.',
            'harga.min'             => 'Harga buku tidak boleh bernilai negatif.',
            'stok.required'         => 'Jumlah stok wajib diisi.',
            'stok.integer'          => 'Jumlah stok harus berupa angka bulat.',
            'stok.min'              => 'Jumlah stok tidak boleh bernilai negatif.',
            'bahasa.required'       => 'Bahasa buku wajib diisi.',
            'bahasa.max'            => 'Bahasa maksimal 20 karakter.',
        ];
    }

    /**
     * Get custom attribute names.
     */
    public function attributes(): array
    {
        return [
            'kode_buku'    => 'kode buku',
            'judul'        => 'judul buku',
            'kategori'     => 'kategori',
            'pengarang'    => 'nama pengarang',
            'penerbit'     => 'nama penerbit',
            'tahun_terbit' => 'tahun terbit',
            'isbn'         => 'ISBN',
            'harga'        => 'harga',
            'stok'         => 'stok',
            'bahasa'       => 'bahasa',
        ];
    }
}