<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\InternshipOffer;
use App\Models\Application;
use App\Models\Internship;
use App\Models\Convention;
use App\Models\CompanyProfile;
use App\Models\StudentProfile;
use Illuminate\Http\Request;
use App\Adapters\PdfGeneratorAdapter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\States\ValidatedState;

class AdminController extends Controller
{
    /**
     * 1. الإحصائيات العامة
     */
    public function getStats()
    {
        $totalStudents = User::where('role', 'student')->count();
        $placedCount = Application::where('status', 'accepted')->count();
        $validatedCount = Internship::where('validated_by_admin', true)->count();
        $activeCompanies = CompanyProfile::count();
        $activeOffers = InternshipOffer::where('status', 'open')->count();

        return response()->json([
            'placed_count' => $placedCount,
            'unplaced_count' => max(0, $totalStudents - $placedCount),
            'validated_count' => $validatedCount,
            'total_students' => $totalStudents,
            'active_companies' => $activeCompanies,
            'active_offers' => $activeOffers
        ]);
    }

    /**
     * 2. جلب عروض التدريب التي تنتظر المراجعة
     */
    public function getPendingOffers()
    {
        return InternshipOffer::with('company')
            ->where('status', 'open')
            ->get();
    }

    /**
     * 3. الموافقة على العرض أو رفضه
     */
    public function updateOfferStatus(Request $request, $id)
    {
        $offer = InternshipOffer::findOrFail($id);
        $offer->status = $request->status;
        $offer->save();

        return response()->json([
            'message' => 'Offer status updated to ' . $request->status
        ]);
    }

    /**
     * 4. جلب الطلاب المقبولين من الشركات (Pending Validations)
     * الذين حالتهم 'accepted' ولم يتم إنشاء تدريب لهم بعد
     */
    public function getPendingPlacements()
    {
        // جلب جميع الطلبات المقبولة
        $applications = Application::with(['student.user', 'offer.company'])
            ->where('status', 'accepted')
            ->orderBy('applied_at', 'desc')
            ->get();

        // فلترة الطلبات التي ليس لها تدريب مسجل
        $pendingApplications = $applications->filter(function($app) {
            $internshipExists = Internship::where('application_id', $app->id)->exists();
            return !$internshipExists;
        });

        if ($pendingApplications->isEmpty()) {
            return response()->json([]);
        }

        $result = $pendingApplications->map(function($app) {
            $student = $app->student;
            $user = $student ? $student->user : null;
            $offer = $app->offer;
            $company = $offer ? $offer->company : null;

            return [
                'id' => $app->id,
                'application_id' => $app->id,
                'student_name' => $user ? $user->name : 'غير معروف',
                'student_email' => $user ? $user->email : '',
                'student_university' => $student ? $student->university : 'غير محدد',
                'student_speciality' => $student ? $student->speciality : 'غير محدد',
                'student_phone' => $student ? $student->phone : 'غير متوفر',
                'student_level' => $student ? $student->level : 'غير محدد',
                'company_name' => $company ? $company->company_name : 'غير معروف',
                'company_location' => $company ? $company->location : '',
                'offer_title' => $offer ? $offer->title : 'غير معروف',
                'offer_description' => $offer ? $offer->description : '',
                'internship_type' => $offer ? $offer->internship_type : '',
                'wilaya' => $offer ? $offer->wilaya : '',
                'start_date' => $offer ? $offer->start_date : '',
                'end_date' => $offer ? $offer->end_date : '',
                'cv_url' => ($student && $student->cv_file) ? asset('storage/' . $student->cv_file) : null,
            ];
        });

        return response()->json($result);
    }

    /**
     * 5. جلب الطلاب الذين تمت المصادقة عليهم (Validated Internships)
     */
    public function getValidatedInternships()
    {
        $internships = Internship::with(['application.student.user', 'application.offer.company', 'convention'])
            ->where('validated_by_admin', true)
            ->orderBy('validation_date', 'desc')
            ->get();

        if ($internships->isEmpty()) {
            return response()->json([]);
        }

        $result = $internships->map(function($internship) {
            $app = $internship->application;
            $student = $app ? $app->student : null;
            $user = $student ? $student->user : null;
            $offer = $app ? $app->offer : null;
            $company = $offer ? $offer->company : null;

            $hasDocuments = $internship->convention ? true : false;

            return [
                'id' => $internship->id,
                'student_name' => $user ? $user->name : 'غير معروف',
                'student_email' => $user ? $user->email : '',
                'student_university' => $student ? $student->university : 'غير محدد',
                'company_name' => $company ? $company->company_name : 'غير معروف',
                'offer_title' => $offer ? $offer->title : 'غير معروف',
                'validation_date' => $internship->validation_date,
                'has_documents' => $hasDocuments,
            ];
        });

        return response()->json($result);
    }

    /**
     * 6. المصادقة على التدريب فقط (Validate Internship)
     */
    public function validatePlacement($id)
    {
        try {
            DB::beginTransaction();

            $application = Application::with(['student.user', 'offer.company'])
                ->where('status', 'accepted')
                ->findOrFail($id);

            $internship = Internship::updateOrCreate(
                ['application_id' => $application->id],
                [
                    'validated_by_admin' => true,
                    'validation_date' => now()
                ]
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Internship validated successfully!',
                'internship_id' => $internship->id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * 7. المصادقة + توليد Convention PDF (مرحلة 7 و 8 معاً)
     */
    public function validateAndGenerate($applicationId)
    {
        try {
            DB::beginTransaction();

            $application = Application::with(['student.user', 'offer.company'])
                ->where('status', 'accepted')
                ->findOrFail($applicationId);

            // التحقق من عدم وجود تدريب مسجل مسبقاً
            $existingInternship = Internship::where('application_id', $application->id)->first();

            if ($existingInternship && $existingInternship->validated_by_admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'This internship has already been validated!'
                ], 400);
            }

            // إنشاء سجل تدريب
            $internship = Internship::updateOrCreate(
                ['application_id' => $application->id],
                [
                    'validated_by_admin' => true,
                    'validation_date' => now()
                ]
            );

            // تجهيز البيانات للـ PDF
            $student = $application->student;
            $user = $student->user;
            $offer = $application->offer;
            $company = $offer->company;

            $data = [
                'internship_id' => $internship->id,
                'student_name' => $user->name ?? 'Student',
                'student_email' => $user->email ?? '',
                'student_university' => $student->university ?? 'University',
                'student_speciality' => $student->speciality ?? 'Speciality',
                'student_level' => $student->level ?? 'Level',
                'student_phone' => $student->phone ?? 'Not available',
                'company_name' => $company->company_name ?? 'Company',
                'company_location' => $company->location ?? '',
                'offer_title' => $offer->title ?? 'Internship Offer',
                'offer_description' => $offer->description ?? '',
                'internship_type' => $offer->internship_type ?? '',
                'wilaya' => $offer->wilaya ?? '',
                'start_date' => $offer->start_date ?? '',
                'end_date' => $offer->end_date ?? '',
                'validation_date' => $internship->validation_date->format('d/m/Y'),
                'generated_date' => now()->format('d/m/Y'),
            ];

            // إنشاء مجلد
            $pdfDirectory = storage_path('app/public/conventions');

            if (!file_exists($pdfDirectory)) {
                mkdir($pdfDirectory, 0777, true);
            }











            

            // توليد PDF باستخدام Adapter Pattern
            $pdfGenerator = new PdfGeneratorAdapter();

            $pdfContent = $pdfGenerator->generate(
                'pdf.convention',
                $data
            );

            $fileName = 'convention_stage_' . $internship->id . '_' . time() . '.pdf';
            $filePath = 'conventions/' . $fileName;

            Storage::disk('public')->put($filePath, $pdfContent);

            // حفظ في convention
            Convention::updateOrCreate(
                ['internship_id' => $internship->id],
                ['agreement_pdf' => $filePath]
            );

            // تحديث حالة الطلب
            $application->changeState(new ValidatedState());

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Internship validated and convention generated!',
                'convention_url' => asset('storage/' . $filePath),
                'internship_id' => $internship->id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * 8. تحميل Convention PDF
     */
    public function downloadConvention($internshipId)
    {
        try {
            $convention = Convention::where('internship_id', $internshipId)->first();

            if (!$convention || !$convention->agreement_pdf) {
                return response()->json([
                    'success' => false,
                    'message' => 'File not found for internship ID: ' . $internshipId
                ], 404);
            }

            $filePath = storage_path('app/public/' . $convention->agreement_pdf);

            if (!file_exists($filePath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File does not exist at path: ' . $filePath
                ], 404);
            }

            return response()->download($filePath, 'convention_stage.pdf', [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="convention_stage_' . $internshipId . '.pdf"'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error downloading file: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * 9. رفض الطلب (Reject Application)
     */
    public function rejectApplication($applicationId, Request $request)
    {
        try {
            DB::beginTransaction();

            $application = Application::with(['student.user', 'offer.company'])
                ->findOrFail($applicationId);

            // التحقق من أن الطلب مقبول من الشركة
            if ($application->status !== 'accepted') {
                return response()->json([
                    'success' => false,
                    'message' => 'This application must be accepted by the company first. Current status: ' . $application->status
                ], 400);
            }

            // تحديث حالة الطلب إلى rejected
            $application->status = 'rejected';
            $application->rejection_reason = $request->rejection_reason;
            $application->rejected_by_admin = true;
            $application->rejected_at = now();
            $application->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Application rejected successfully!'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * 10. جلب الطلبات المرفوضة (Get Rejected Applications)
     */
    public function getRejectedApplications()
    {
        $applications = Application::with(['student.user', 'offer.company'])
            ->where('status', 'rejected')
            ->where('rejected_by_admin', true)
            ->orderBy('rejected_at', 'desc')
            ->get();

        if ($applications->isEmpty()) {
            return response()->json([]);
        }

        $result = $applications->map(function($app) {
            $student = $app->student;
            $user = $student ? $student->user : null;
            $offer = $app->offer;
            $company = $offer ? $offer->company : null;

            return [
                'id' => $app->id,
                'application_id' => $app->id,
                'student_name' => $user ? $user->name : 'Unknown',
                'student_email' => $user ? $user->email : '',
                'student_university' => $student ? $student->university : 'Not specified',
                'student_speciality' => $student ? $student->speciality : 'Not specified',
                'student_phone' => $student ? $student->phone : 'Not available',
                'student_level' => $student ? $student->level : 'Not specified',
                'company_name' => $company ? $company->company_name : 'Unknown',
                'company_location' => $company ? $company->location : '',
                'offer_title' => $offer ? $offer->title : 'Unknown',
                'offer_description' => $offer ? $offer->description : '',
                'internship_type' => $offer ? $offer->internship_type : '',
                'wilaya' => $offer ? $offer->wilaya : '',
                'start_date' => $offer ? $offer->start_date : '',
                'end_date' => $offer ? $offer->end_date : '',
                'cv_url' => ($student && $student->cv_file) ? asset('storage/' . $student->cv_file) : null,
                'rejection_reason' => $app->rejection_reason,
            ];
        });

        return response()->json($result);
    }
}
