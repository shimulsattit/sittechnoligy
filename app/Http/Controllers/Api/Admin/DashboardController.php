<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\AdmissionApplication;
use App\Models\Course;
use App\Models\Notice;
use App\Models\StudentResult;

class DashboardController extends AdminController
{
    public function index()
    {
        return response()->json([
            'data' => [
                'courses' => Course::count(),
                'notices' => Notice::count(),
                'results' => StudentResult::count(),
                'admissions' => AdmissionApplication::count(),
                'pending_admissions' => AdmissionApplication::where('status', 'pending')->count(),
                'recent_admissions' => AdmissionApplication::latest()->limit(5)->get(),
                'recent_notices' => Notice::latest()->limit(5)->get(),
            ],
        ]);
    }
}
