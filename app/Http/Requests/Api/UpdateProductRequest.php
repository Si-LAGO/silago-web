<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    /**
     * Tentukan apakah user berhak melakukan request ini.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi untuk request.
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:150'],
            'description' => ['sometimes', 'nullable', 'string'],
            'condition' => ['sometimes', 'required', 'string', 'in:Baru (BNIB),Baru,Bekas Layak,Bekas'],
            'specification' => ['sometimes', 'nullable', 'string'],
            'completeness' => ['sometimes', 'nullable', 'string', 'max:255'],
            'sell_reason' => ['sometimes', 'nullable', 'string'],
            'price' => ['sometimes', 'required', 'numeric', 'min:1'],
            'category_id' => ['sometimes', 'required', 'exists:categories,id'],
            // Batas tetap: maksimal 3 foto, 1 MB per foto (tidak bisa diubah admin).
            'photos' => ['sometimes', 'array', 'min:1', 'max:3'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
        ];
    }

    public function messages(): array
    {
        return [
            'photos.min' => 'Pilih minimal 1 foto barang.',
            'photos.max' => 'Jumlah foto barang maksimal 3 foto.',
            'photos.*.image' => 'File yang dipilih harus berupa gambar.',
            'photos.*.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photos.*.max' => 'Ukuran setiap foto maksimal 1 MB.',
        ];
    }
}
