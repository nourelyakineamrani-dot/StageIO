<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InternshipOffer;
use App\Models\Application;
use App\Models\CompanyProfile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{
    /**
     * جلب بيانات ملف الشركة
     */
    public function getProfile()
    {
        $profile = CompanyProfile::where('user_id', Auth::id())->first();
        
        if (!$profile) {
            // إنشاء ملف شركة فارغ إذا لم يوجد
            $profile = CompanyProfile::create([
                'user_id' => Auth::id(),
                'company_name' => '',
                'description' => '',
                'location' => '',
                'website' => '',
            ]);
        }
        
        // إضافة رابط اللوجو الكامل
        if ($profile->logo) {
            $profile->logo_url = asset('storage/' . $profile->logo);
        }
        
        return response()->json($profile);
    }

    /**
     * تحديث بيانات ملف الشركة (مع رفع اللوجو)
     */
    public function updateProfile(Request $request)
    {
        $profile = CompanyProfile::where('user_id', Auth::id())->first();
        
        if (!$profile) {
            $profile = CompanyProfile::create(['user_id' => Auth::id()]);
        }
        
        // تجهيز البيانات حسب أسماء الأعمدة في قاعدة البيانات
        $data = [];
        
        if ($request->has('company_name')) {
            $data['company_name'] = $request->company_name;
        }
        if ($request->has('description')) {
            $data['description'] = $request->description;
        }
        if ($request->has('website')) {
            $data['website'] = $request->website;
        }
        if ($request->has('location')) {
            $data['location'] = $request->location;
        }
        
        // معالجة رفع اللوجو
        if ($request->hasFile('logo')) {
            // حذف اللوجو القديم إذا وجد
            if ($profile->logo && Storage::disk('public')->exists($profile->logo)) {
                Storage::disk('public')->delete($profile->logo);
            }
            
            $path = $request->file('logo')->store('company_logos', 'public');
            $data['logo'] = $path;
        }
        
        $profile->update($data);
        
        $response = $profile->fresh();
        if ($response->logo) {
            $response->logo_url = asset('storage/' . $response->logo);
        }
        
        return response()->json([
            'message' => 'تم حفظ البيانات بنجاح',
            'profile' => $response
        ]);
    }

    public function getStats()
    {
        $company = CompanyProfile::where('user_id', Auth::id())->first();
        if (!$company) return response()->json([], 404);

        $totalApps = Application::whereIn('offer_id', function($query) use ($company) {
            $query->select('id')->from('internship_offers')->where('company_id', $company->id);
        })->count();

        $accepted = Application::where('status', 'accepted')
            ->whereIn('offer_id', function($query) use ($company) {
                $query->select('id')->from('internship_offers')->where('company_id', $company->id);
            })->count();

        return response()->json([
            ['label' => 'Total Applications', 'value' => $totalApps, 'period' => 'overall'],
            ['label' => 'Accepted', 'value' => $accepted, 'period' => 'overall'],
            ['label' => 'Pending', 'value' => $totalApps - $accepted, 'period' => 'waiting']
        ]);
    }

      public function getApplicants()
    {
        $company = CompanyProfile::where('user_id', Auth::id())->first();
        if (!$company) return response()->json([]);

        return Application::with(['student.user', 'student.skills', 'offer.skills'])
            ->whereIn('offer_id', function($query) use ($company) {
                $query->select('id')->from('internship_offers')->where('company_id', $company->id);
            })
            ->orderBy('applied_at', 'desc')
            ->get()
            ->map(function($app) {
                $student = $app->student;
                $user = $student->user;
                
                // حساب المهارات المتطابقة
                $offerSkills = $app->offer->skills->pluck('id')->toArray();
                $studentSkills = $student->skills;
                $matched = $studentSkills->whereIn('id', $offerSkills)->values();
                $rate = count($offerSkills) > 0 ? (count($matched) / count($offerSkills)) * 100 : 0;

                return [
                    'id' => $app->id,
                    'status' => $app->status,
                    'applied_at' => $app->applied_at,
                    'internship_title' => $app->offer->title ?? 'N/A',
                    
                    // معلومات الطالب الكاملة
                    'student_name' => $user->name ?? 'N/A',
                    'student_email' => $user->email ?? 'N/A',
                    'student_university' => $student->university ?? 'غير محدد',
                    'student_speciality' => $student->speciality ?? 'غير محدد',
                    'student_level' => $student->level ?? 'غير محدد',
                    'student_phone' => $student->phone ?? 'غير متوفر',
                    'student_github' => $student->github_link ?? null,
                    'student_portfolio' => $student->portfolio_link ?? null,
                    
                    // الملفات
                    'cv_url' => $student->cv_file ? asset('storage/' . $student->cv_file) : null,
                    
                    // المهارات
                    'matched_skills' => $matched,
                    'match_rate' => round($rate),
                    'student_all_skills' => $studentSkills->map(function($skill) {
                        return ['id' => $skill->id, 'name' => $skill->name];
                    }),
                    'offer_required_skills' => $app->offer->skills->map(function($skill) {
                        return ['id' => $skill->id, 'name' => $skill->name];
                    })
                ];
            });
    }
    public function updateApplicationStatus(Request $request, $id)
    {
        $application = Application::findOrFail($id);
        $application->update(['status' => $request->status]);
        return response()->json(['message' => 'Status updated successfully']);
    }

    public function myOffers()
    {
        $company = CompanyProfile::where('user_id', Auth::id())->first();
        if (!$company) return response()->json([]);
        
        return InternshipOffer::with('skills')
            ->where('company_id', $company->id)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function storeOffer(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'internship_type' => 'required|string',
            'wilaya' => 'required|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'skills' => 'array'
        ]);

        $company = CompanyProfile::where('user_id', Auth::id())->first();
        if (!$company) return response()->json(['message' => 'Profile not found'], 404);

        $offer = InternshipOffer::create([
            'company_id' => $company->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'internship_type' => $validated['internship_type'],
            'wilaya' => $validated['wilaya'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'status' => 'open',
        ]);

        if (!empty($validated['skills'])) {
            $offer->skills()->sync($validated['skills']);
        }

        return response()->json(['message' => 'Offer created successfully', 'offer' => $offer], 201);
    }

    public function updateOffer(Request $request, $id)
    {
        $offer = InternshipOffer::findOrFail($id);
        $offer->update($request->except('skills'));

        if ($request->has('skills')) {
            $offer->skills()->sync($request->skills);
        }

        return response()->json($offer);
    }

    public function deleteOffer($id)
    {
        $offer = InternshipOffer::findOrFail($id);
        $offer->delete();
        return response()->json(['message' => 'Offer deleted successfully']);
    }





    


}