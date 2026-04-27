<?php

namespace App\Http\Controllers;

use App\Models\InternshipOffer;
use Illuminate\Http\Request;

class InternshipController extends Controller
{
    public function index(Request $request)
    {
        // جلب العروض المفتوحة مع علاقات الشركة والمهارات
        $query = InternshipOffer::with(['company', 'skills'])->where('status', 'open');

        // البحث بالعنوان (Title) - مهم جداً لعمل البحث
        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        // الفلترة بالولاية
        if ($request->filled('wilaya')) {
            $query->where('wilaya', $request->wilaya);
        }

        // الفلترة بنوع التربص
        if ($request->filled('internship_type')) {
            $query->where('internship_type', $request->internship_type);
        }

        // الفلترة بالمهارات (علاقة Many-to-Many)
        if ($request->filled('skill_id')) {
            $query->whereHas('skills', function($q) use ($request) {
                $q->where('skills.id', $request->skill_id);
            });
        }

        return response()->json($query->get());
    }
}