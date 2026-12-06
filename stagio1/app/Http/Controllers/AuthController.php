<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\CompanyProfile;
use App\Models\StudentProfile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $fields = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string'
        ]);

        $user = User::where('email', $fields['email'])->first();

        if (!$user || !Hash::check($fields['password'], $user->password)) {
            return response([
                'status' => 'error',
                'message' => 'Email or password is incorrect'
            ], 401);
        }

        $token = $user->createToken('stagio_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
            'role' => trim(strtolower($user->role))
        ], 200);
    }

    public function register(Request $request)
    {
        $role = trim(strtolower($request->role));
        
        // ✅ التحقق حسب نوع المستخدم
        if ($role === 'company') {
            // الشركة: التحقق من الاسم والبريد الإلكتروني
            $existingUserByName = User::where('name', $request->name)->first();
            $existingUserByEmail = User::where('email', $request->email)->first();
            
            if ($existingUserByName) {
                return response()->json([
                    'message' => 'This name is already taken. Please use a different name.'
                ], 422);
            }
            
            if ($existingUserByEmail) {
                return response()->json([
                    'message' => 'This email address is already registered. Please login instead.'
                ], 422);
            }
        } else if ($role === 'student') {
            // الطالب: التحقق من البريد الإلكتروني فقط
            $existingUserByEmail = User::where('email', $request->email)->first();
            
            if ($existingUserByEmail) {
                return response()->json([
                    'message' => 'This email address is already registered. Please login instead.'
                ], 422);
            }
        }
        
        $rules = [
            'name' => 'required|string',
            'email' => 'required|string|email|unique:users,email',
            'password' => 'required|string|confirmed',
            'role' => 'required|string|in:student,company'
        ];
        
        // إذا كان الدور company، أضف التحقق على registration_number
        if ($request->role === 'company') {
            $rules['registration_number'] = [
                'required',
                'string',
                'regex:/^\d{15}$|^\d{20}$/',
                'unique:company_profiles,registration_number',
                function ($attribute, $value, $fail) {
                    $firstTwoDigits = substr($value, 0, 2);
                    $validWilayas = array_map(function($num) {
                        return str_pad($num, 2, '0', STR_PAD_LEFT);
                    }, range(1, 58));
                    
                    if (!in_array($firstTwoDigits, $validWilayas)) {
                        $fail('Invalid commercial registration number. Must start with a valid wilaya code (01-58).');
                    }
                },
            ];
        }
        
        $fields = $request->validate($rules, [
            'registration_number.required' => 'Commercial registration number is required for companies',
            'registration_number.regex' => 'NIF must be 15 or 20 digits',
            'registration_number.unique' => 'This commercial registration number is already registered in the system.',
            'email.unique' => 'This email address is already registered. Please login instead.',
        ]);

        // ✅ التحقق من البريد حسب نوع المستخدم
        $email = strtolower($fields['email']);
        
        if ($role === 'student') {
            // الطالب: يجب أن يكون بريداً جامعياً
            $allowedDomains = [
                'univ.dz'
            ];
            
            $isValidUniversityEmail = false;
            foreach ($allowedDomains as $domain) {
                if (str_ends_with($email, '@' . $domain)) {
                    $isValidUniversityEmail = true;
                    break;
                }
            }
            
            if (!$isValidUniversityEmail) {
                return response()->json([
                    'message' => 'Students must use a university email address (name@univ.dz)'
                ], 422);
            }
        }
        
        // الشركة: يمكن استخدام أي بريد إلكتروني صالح (التحقق من صيغة البريد فقط)
        if ($role === 'company') {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return response()->json([
                    'message' => 'Please enter a valid email address'
                ], 422);
            }
        }

        // 1. إنشاء المستخدم
        $user = User::create([
            'name' => $fields['name'],
            'email' => $fields['email'],
            'password' => Hash::make($fields['password']),
            'role' => $role,
        ]);

        // 2. إنشاء الملف الشخصي حسب نوع المستخدم
        if ($user->role === 'company') {
            CompanyProfile::create([
                'user_id' => $user->id,
                'company_name' => $user->name,
                'registration_number' => $fields['registration_number'],
                'location' => 'Constantine',
                'description' => ''
            ]);
        }
        
        if ($user->role === 'student') {
            StudentProfile::create([
                'user_id' => $user->id,
                'university' => '',
                'speciality' => '',
                'level' => '',
            ]);
        }

        $token = $user->createToken('stagio_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
            'role' => $user->role
        ], 201);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response(['message' => 'Logged out successfully'], 200);
    }
}