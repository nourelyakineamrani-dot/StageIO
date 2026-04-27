<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StudentProfile;
use App\Models\Skill; 
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class CVController extends Controller
{
    /**
     * عرض بيانات الطالب (Profile)
     */
    public function show(Request $request)
    {
        $profile = StudentProfile::with('skills', 'user')
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$profile) {
            // إنشاء ملف تعريف فارغ إذا لم يوجد
            $profile = StudentProfile::create([
                'user_id' => $request->user()->id,
                'university' => '',
                'speciality' => '',
                'level' => '',
                'phone' => '',
                'github_link' => '',
                'portfolio_link' => '',
                'cv_file' => null,
            ]);
        }

        // إضافة اسم المستخدم
        $profile->name = $request->user()->name;
        
        // إضافة رابط الملف الكامل إذا وجد
        if ($profile->cv_file) {
            $profile->cv_url = asset('storage/' . $profile->cv_file);
        }

        return response()->json($profile);
    }

    /**
     * حفظ وتحديث بيانات الطالب (Profile)
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'university' => 'nullable|string',
                'speciality' => 'nullable|string',
                'level' => 'nullable|string',
                'phone' => 'nullable|string',
                'github_link' => 'nullable|url',
                'portfolio_link' => 'nullable|url',
                'skills' => 'array',
                'cv_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120', // 5MB max
            ]);

            $user = Auth::user();
            
            // البحث عن الملف الشخصي أو إنشاؤه
            $profile = StudentProfile::where('user_id', $user->id)->first();
            
            if (!$profile) {
                $profile = new StudentProfile();
                $profile->user_id = $user->id;
            }

            // تحديث الحقول الأساسية
            if ($request->has('university')) {
                $profile->university = $request->university;
            }
            if ($request->has('speciality')) {
                $profile->speciality = $request->speciality;
            }
            if ($request->has('level')) {
                $profile->level = $request->level;
            }
            if ($request->has('phone')) {
                $profile->phone = $request->phone;
            }
            if ($request->has('github_link')) {
                $profile->github_link = $request->github_link;
            }
            if ($request->has('portfolio_link')) {
                $profile->portfolio_link = $request->portfolio_link;
            }

            // معالجة رفع الملف (CV)
            if ($request->hasFile('cv_file')) {
                $file = $request->file('cv_file');
                
                // حذف الملف القديم إذا وجد
                if ($profile->cv_file && Storage::disk('public')->exists($profile->cv_file)) {
                    Storage::disk('public')->delete($profile->cv_file);
                }
                
                // حفظ الملف الجديد
                $fileName = 'cv_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('student_cvs', $fileName, 'public');
                $profile->cv_file = $path;
            }

            $profile->save();

            // تحديث المهارات (Many-to-Many)
            if ($request->has('skills')) {
                $profile->skills()->sync($request->skills);
            }

            // إرجاع البيانات المحدثة
            $updatedProfile = StudentProfile::with('skills', 'user')
                ->where('user_id', $user->id)
                ->first();
            
            if ($updatedProfile->cv_file) {
                $updatedProfile->cv_url = asset('storage/' . $updatedProfile->cv_file);
            }
            $updatedProfile->name = $user->name;

            return response()->json([
                'success' => true,
                'message' => 'Profile saved successfully!',
                'profile' => $updatedProfile
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}