<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAdminRequest extends FormRequest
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
        $id=$this->route('admin');
        return [
            'name' => 'required|string',
            'phone' => 'required|string|regex:/^01[0-9]{9}$/|unique:users,phone,'.$id,
            'email' => 'required|email',
            'role' => 'required',
            'avatar' => 'nullable|image'
        ];
    }
    public function messages()
    {
        return [
            'name.required' => __('حقل الاسم مطلوب.'),
            'name.string' => __('يجب أن يكون الاسم نصًا.'),
            'name.max' => __('يجب ألا يزيد الاسم عن 255 حرفًا.'),

            'phone.required' => __('حقل الهاتف مطلوب.'),
            'phone.string' => __('يجب أن يكون الهاتف نصًا.'),
            'phone.max' => __('يجب ألا يزيد الهاتف عن 255 حرفًا.'),
            'phone.regex' => __('يجب أن يكون الهاتف رقم هاتف مصري صالح.'),
            'phone.unique' => __('رقم الهاتف مستخدم بالفعل.'),

            'email.required' => __('حقل البريد الإلكتروني مطلوب.'),
            'email.email' => __('يجب أن يكون البريد الإلكتروني عنوان بريد إلكتروني صالحًا.'),


            'role.required' => __('الدور مطلوب.'),
        ];
    }
}
