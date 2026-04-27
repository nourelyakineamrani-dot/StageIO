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
                'message' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة'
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
        $fields = $request->validate([
            'name' => 'required|string',
            'email' => 'required|string|unique:users,email',
            'password' => 'required|string|confirmed',
            'role' => 'required|string|in:student,company'
        ]);

        // ✅ التحقق من البريد حسب نوع المستخدم
        $role = trim(strtolower($fields['role']));
        $email = strtolower($fields['email']);
        
        if ($role === 'student') {
            // الطالب: يجب أن يكون بريداً جامعياً
            $allowedDomains = [
                'univ.dz',
                'usthb.dz',
                'umc.edu.dz',
                'univ-constantine.dz',
                'univ-setif.dz',
                'univ-oran.dz',
                'univ-annaba.dz',
                'univ-blida.dz',
                'univ-tiziouzou.dz',
                'univ-bejaia.dz',
                'univ-tlemcen.dz',
                'univ-saida.dz',
                'univ-mascara.dz',
                'univ-mosta.dz',
                'univ-chlef.dz',
                'univ-relizane.dz',
                'univ-batna.dz',
                'univ-khenchela.dz',
                'univ-ouargla.dz',
                'univ-adrar.dz',
                'univ-ghardaia.dz',
                'educa.dz',
                'edu.dz'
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
                    'message' => 'يجب استخدام بريد إلكتروني جامعي صالح للتسجيل كطالب (مثال: name@univ.dz)'
                ], 422);
            }
        }
        
        // الشركة: يمكن استخدام أي بريد إلكتروني صالح (التحقق من صيغة البريد فقط)
        if ($role === 'company') {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return response()->json([
                    'message' => 'يرجى إدخال بريد إلكتروني صحيح'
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
                'location' => 'Constantine',
                'description' => 'Welcome to our company profile.'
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
        return response(['message' => 'تم تسجيل الخروج بنجاح'], 200);
    }
}