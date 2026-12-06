<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StudentProfile;
use App\Models\Skill;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Builders\StudentCVBuilder;

class CVController extends Controller
{
    public function show(Request $request)
    {
        $profile = StudentProfile::with('skills', 'user')
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$profile) {
            $profile = StudentProfile::create([
                'user_id' => $request->user()->id,
                'university' => '',
                'speciality' => '',
                'level' => '',
                'phone' => '',
                'github_link' => '',
                'portfolio_link' => '',
                'cv_file' => null,
                'projects' => '',
            ]);
        }

        $profile->name = $request->user()->name;

        if ($profile->cv_file) {
            $profile->cv_url = asset('storage/' . $profile->cv_file);
        }

        return response()->json($profile);
    }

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
                'projects' => 'nullable|string',
                'skills' => 'array',
                'cv_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ]);

            $user = Auth::user();

            $profile = StudentProfile::where('user_id', $user->id)->first();

            if (!$profile) {
                $profile = new StudentProfile();
                $profile->user_id = $user->id;
            }












            
            // Builder Pattern: Build student CV data
            $cvBuilder = new StudentCVBuilder(
                $profile->getAttributes()
            );

            if ($request->has('university')) {
                $cvBuilder->withUniversity($request->university);
            }

            if ($request->has('speciality')) {
                $cvBuilder->withSpeciality($request->speciality);
            }

            if ($request->has('level')) {
                $cvBuilder->withLevel($request->level);
            }

            if ($request->has('phone')) {
                $cvBuilder->withPhone($request->phone);
            }

            if ($request->has('github_link')) {
                $cvBuilder->withGithubLink($request->github_link);
            }

            if ($request->has('portfolio_link')) {
                $cvBuilder->withPortfolioLink($request->portfolio_link);
            }

            if ($request->has('projects')) {
                $cvBuilder->withProjects($request->projects);
            }

            $profile->fill($cvBuilder->build());

            // Original CV file upload functionality
            if ($request->hasFile('cv_file')) {
                $file = $request->file('cv_file');

                if ($profile->cv_file && Storage::disk('public')->exists($profile->cv_file)) {
                    Storage::disk('public')->delete($profile->cv_file);
                }

                $fileName = 'cv_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('student_cvs', $fileName, 'public');
                $profile->cv_file = $path;
            }

            $profile->save();

            // Original skills synchronization functionality
            if ($request->has('skills')) {
                $profile->skills()->sync($request->skills);
            }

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
