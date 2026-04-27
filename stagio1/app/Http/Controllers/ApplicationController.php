<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Application;
use App\Models\InternshipOffer;
use App\Models\StudentProfile;
use App\Models\Internship;
use App\Models\Convention;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    /**
     * 1. جلب طلبات الطالب الحالي (لصفحة My Applications)
     */
    public function index()
    {
        $user = Auth::user();
        
        // التحقق من وجود مستخدم
        if (!$user) {
            return response()->json(['message' => 'User not authenticated'], 401);
        }
        
        // العثور على بروفايل الطالب
        $studentProfile = StudentProfile::where('user_id', $user->id)->first();
        
        // إذا لم يملك الطالب بروفايل، نقوم بإنشاؤه تلقائياً
        if (!$studentProfile) {
            $studentProfile = StudentProfile::create([
                'user_id' => $user->id,
                'university' => '',
                'speciality' => '',
                'level' => '',
                'phone' => '',
                'github_link' => '',
                'portfolio_link' => '',
            ]);
        }
        
        // جلب جميع الطلبات باستخدام student_id مع العلاقات
        $applications = Application::with(['offer.company', 'internship.convention'])
            ->where('student_id', $studentProfile->id)
            ->orderBy('applied_at', 'desc')
            ->get();
        
        // إذا لم توجد طلبات، نرجع مصفوفة فارغة مع معلومات debug
        if ($applications->isEmpty()) {
            return response()->json([
                'message' => 'No applications found',
                'debug' => [
                    'user_id' => $user->id,
                    'student_profile_id' => $studentProfile->id,
                    'student_profile_exists' => true
                ]
            ]);
        }
        
        $result = $applications->map(function ($app) {
            $hasConvention = $app->internship && $app->internship->convention ? true : false;
            $conventionUrl = $app->internship && $app->internship->convention 
                ? asset('storage/' . $app->internship->convention->agreement_pdf) 
                : null;
            
            return [
                'id' => $app->id,
                'offer_title' => $app->offer->title ?? 'N/A',
                'company_name' => $app->offer->company->company_name ?? 'Unknown',
                'status' => $app->status,
                'applied_at' => $app->applied_at,
                'internship_id' => $app->internship ? $app->internship->id : null,
                'has_convention' => $hasConvention,
                'convention_url' => $conventionUrl,
                'rejection_reason' => $app->rejection_reason,
                'rejected_by_admin' => $app->rejected_by_admin,
                'rejected_at' => $app->rejected_at,
            ];
        });
        
        return response()->json($result);
    }

    /**
     * 2. إرسال طلب جديد (Apply)
     */
    public function store(Request $request)
    {
        $request->validate(['offer_id' => 'required|exists:internship_offers,id']);

        $user = Auth::user();
        
        if (!$user) {
            return response()->json(['message' => 'User not authenticated'], 401);
        }
        
        // العثور على بروفايل الطالب أو إنشاؤه
        $studentProfile = StudentProfile::where('user_id', $user->id)->first();
        
        if (!$studentProfile) {
            $studentProfile = StudentProfile::create([
                'user_id' => $user->id,
                'university' => '',
                'speciality' => '',
                'level' => '',
                'phone' => '',
                'github_link' => '',
                'portfolio_link' => '',
            ]);
        }

        // التحقق من عدم التقديم مرتين على نفس العرض
        $exists = Application::where('student_id', $studentProfile->id)
            ->where('offer_id', $request->offer_id)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false, 
                'message' => 'You already applied to this offer'
            ], 400);
        }

        $application = Application::create([
            'student_id' => $studentProfile->id,
            'offer_id' => $request->offer_id,
            'status' => 'pending',
            'applied_at' => now(),
        ]);

        return response()->json([
            'success' => true, 
            'message' => 'Applied successfully!',
            'application' => $application
        ]);
    }

    /**
     * 3. تغيير حالة الطلب (خاص بالشركة)
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:accepted,rejected',
        ]);

        $application = Application::findOrFail($id);
        $application->update(['status' => $request->status]);

        return response()->json([
            'message' => 'Candidate status updated to ' . $request->status
        ]);
    }

    /**
     * 4. تحميل Convention PDF للطالب
     */
    public function downloadConvention($applicationId)
    {
        try {
            $user = Auth::user();
            $studentProfile = StudentProfile::where('user_id', $user->id)->first();
            
            if (!$studentProfile) {
                return response()->json(['message' => 'Student profile not found'], 404);
            }
            
            $application = Application::where('id', $applicationId)
                ->where('student_id', $studentProfile->id)
                ->first();
            
            if (!$application) {
                return response()->json(['message' => 'Application not found'], 404);
            }
            
            $internship = Internship::where('application_id', $application->id)->first();
            
            if (!$internship) {
                return response()->json(['message' => 'Internship not validated yet'], 404);
            }
            
            $convention = Convention::where('internship_id', $internship->id)->first();
            
            if (!$convention || !$convention->agreement_pdf) {
                return response()->json(['message' => 'Convention not available yet'], 404);
            }
            
            $filePath = storage_path('app/public/' . $convention->agreement_pdf);
            
            if (!file_exists($filePath)) {
                return response()->json(['message' => 'File not found'], 404);
            }
            
            return response()->download($filePath, 'convention_stage.pdf', [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="convention_stage_' . $application->id . '.pdf"'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error downloading convention: ' . $e->getMessage()
            ], 500);
        }
    }
}