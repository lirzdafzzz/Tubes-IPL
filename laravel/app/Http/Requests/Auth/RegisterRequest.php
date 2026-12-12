<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['pembeli', 'penjual'])],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'alamat_pengiriman' => ['nullable', 'string'],
            'nama_toko' => ['required_if:role,penjual', 'nullable', 'string', 'max:100'],
            'deskripsi_toko' => ['nullable', 'string'],
        ];
    }
}
