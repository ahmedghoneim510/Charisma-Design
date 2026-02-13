<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class StoreAdminRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:255|regex:/^01[0-9]{9}$/|unique:users,phone',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:8|max:255',
            'confirm_password'=>'required|same:password',
            'role'=>'required',
        ];
    }
}
