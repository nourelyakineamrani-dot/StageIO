<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CompanyRegisterRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        // قائمة الولايات الجزائرية (01 إلى 58)
        $wilayas = implode(',', range(1, 58));
        // إضافة صفر للأرقام من 1 إلى 9
        $wilayasFormatted = '0[1-9]|1[0-9]|2[0-9]|3[0-9]|4[0-9]|5[0-8]';
        
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:student,company',
            'registration_number' => [
                'required_if:role,company',
                'string',
                'regex:/^\d{15}$|^\d{20}$/', // 15 أو 20 رقم فقط
                'unique:company_profiles,registration_number',
                function ($attribute, $value, $fail) use ($wilayasFormatted) {
                    // التحقق من أول رقمين (رمز الولاية)
                    $firstTwoDigits = substr($value, 0, 2);
                    if (!preg_match('/^(' . $wilayasFormatted . ')$/', $firstTwoDigits)) {
                        $fail('رقم السجل التجاري خاطئ: رمز الولاية غير صحيح (يجب أن يكون بين 01 و 58)');
                    }
                },
            ],
        ];
    }

    public function messages()
    {
        return [
            'registration_number.required_if' => 'رقم السجل التجاري مطلوب للشركات',
            'registration_number.regex' => 'رقم السجل التجاري خاطئ: يجب أن يتكون من 15 أو 20 رقماً فقط',
            'registration_number.unique' => 'رقم السجل التجاري مسجل مسبقاً في النظام',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'خطأ في البيانات المدخلة',
            'errors' => $validator->errors()
        ], 422));
    }
}