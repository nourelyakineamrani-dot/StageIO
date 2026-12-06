<?php
namespace App\Http\Controllers;
use App\Adapters\ConventionAdapterFactory;
use App\Models\Convention;
use App\Models\StudentProfile;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use InvalidArgumentException;
use Throwable;

class ConventionExportController extends Controller {
    public function download(Request $request, $internshipId) {
        $format = strtolower($request->query('format', 'pdf'));
        $extensions = ['pdf' => 'pdf', 'png' => 'png', 'docx' => 'docx', 'word' => 'docx'];
        if (!isset($extensions[$format])) {
            return response()->json(['success'=>false, 'message'=>'Choose pdf, png or docx.'], 422);
        }
        try {
            $convention = Convention::with('internship.application.offer')
                ->where('internship_id', $internshipId)->firstOrFail();
            $application = $convention->internship?->application;
            if (!$application) return response()->json(['success'=>false,'message'=>'Application not found.'],404);

            $user = Auth::user();
            $role = $user->role ?? '';
            $authorized = $role === 'admin';
            if ($role === 'student') {
                $profile = StudentProfile::where('user_id',$user->id)->first();
                $authorized = $profile && (int)$application->student_id === (int)$profile->id;
            } elseif ($role === 'company') {
                $company = CompanyProfile::where('user_id',$user->id)->first();
                $authorized = $company && $application->offer &&
                    (int)$application->offer->company_id === (int)$company->id;
            }
            if (!$authorized) return response()->json(['success'=>false,'message'=>'Unauthorized.'],403);

            $data = $convention->convention_data;
            // Legacy records remain downloadable as their original PDF.
            if (!$data && $format === 'pdf' && $convention->agreement_pdf) {
                $path = storage_path('app/public/'.$convention->agreement_pdf);
                if (is_file($path)) return response()->download($path, 'convention_stage_'.$internshipId.'.pdf');
            }
            if (!$data) return response()->json([
                'success'=>false,
                'message'=>'Old convention: regenerate it to enable PNG and Word exports.'
            ],409);

            $content = ConventionAdapterFactory::make($format)->generate('pdf.convention', $data);
            $ext = $extensions[$format];
            $mime = match($ext) {
                'pdf' => 'application/pdf',
                'png' => 'image/png',
                default => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            };
            return response($content,200,[
                'Content-Type'=>$mime,
                'Content-Disposition'=>'attachment; filename="convention_stage_'.$internshipId.'.'.$ext.'"'
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json(['success'=>false,'message'=>$e->getMessage()],422);
        } catch (Throwable $e) {
            return response()->json(['success'=>false,'message'=>'Export failed: '.$e->getMessage()],500);
        }
    }
}
