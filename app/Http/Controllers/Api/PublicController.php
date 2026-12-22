<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AdmissionApplication;
use App\Models\Course;
use App\Models\Notice;
use App\Models\RegionalCenter;
use App\Models\Setting;
use App\Models\StudentResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PublicController extends Controller
{
    /** Site settings used to brand the whole frontend. */
    public function settings(Request $request)
    {
        return $this->cachedJson($request, ['data' => Setting::allCached()]);
    }

    public function courses(Request $request)
    {
        $courses = Cache::remember('public_courses', 3600, function () {
            // Cache plain arrays only: with serializable_classes=false, cached
            // Eloquent Collections come back as __PHP_Incomplete_Class.
            return Course::active()->orderBy('sort_order')->orderBy('id')->get()->toArray();
        });

        return $this->cachedJson($request, ['data' => $courses]);
    }

    public function course(Request $request, string $slug)
    {
        $course = Course::active()->where('slug', $slug)->firstOrFail();

        return $this->cachedJson($request, ['data' => $course->toArray()]);
    }

    public function notices(Request $request)
    {
        $notices = Cache::remember('public_notices', 3600, function () {
            return Notice::active()
                ->orderByDesc('notice_date')
                ->orderByDesc('id')
                ->limit(50)
                ->get()
                ->toArray();
        });

        return $this->cachedJson($request, ['data' => $notices]);
    }

    public function notice(Request $request, string $slug)
    {
        $notice = Notice::active()->where('slug', $slug)->firstOrFail();

        return $this->cachedJson($request, ['data' => $notice->toArray()]);
    }

    public function regionalCenters(Request $request)
    {
        $centers = Cache::remember('public_regional_centers', 3600, function () {
            // Plain arrays only in cache (see courses()).
            return RegionalCenter::active()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->toArray();
        });

        return $this->cachedJson($request, ['data' => $centers]);
    }

    /**
     * Search student result by registration number (primary) or roll number.
     * GET /api/results/search?registration_number=...  or  ?roll_no=...
     */
    public function searchResult(Request $request)
    {
        $request->validate([
            'registration_number' => ['nullable', 'string', 'max:100'],
            'roll_no' => ['nullable', 'string', 'max:100'],
        ]);

        $registration = trim((string) $request->input('registration_number'));
        $roll = trim((string) $request->input('roll_no'));

        if ($registration === '' && $roll === '') {
            return response()->json([
                'message' => 'Please enter a registration number or roll number.',
            ], 422);
        }

        $query = StudentResult::query();
        if ($registration !== '') {
            $query->where('registration_number', $registration);
        } else {
            $query->where('roll_no', $roll);
        }

        $results = $query->orderByDesc('passing_year')->get();

        if ($results->isEmpty()) {
            return response()->json([
                'message' => 'No result found. Please check the number and try again.',
                'data' => [],
            ], 404);
        }

        return response()->json(['data' => $results]);
    }

    /** Online admission application form. */
    public function storeAdmission(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'father_name' => ['nullable', 'string', 'max:255'],
            'mother_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'course_id' => ['nullable', 'integer', 'exists:courses,id'],
            'address' => ['nullable', 'string', 'max:1000'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        if (! empty($data['course_id'])) {
            $data['course_name'] = Course::find($data['course_id'])?->title;
        }

        $application = AdmissionApplication::create($data);

        return response()->json([
            'message' => 'Your admission application has been submitted successfully.',
            'data' => ['id' => $application->id],
        ], 201);
    }

    /**
     * Public read-only JSON with HTTP caching: browsers/CDN may reuse it
     * briefly and revalidate with ETag (304) afterwards. Server-side data
     * caches are already invalidated on every admin update, so content
     * changes appear within a minute at most.
     */
    private function cachedJson(Request $request, array $payload)
    {
        $response = response()->json($payload);
        $response->setCache([
            'public' => true,
            'max_age' => 60,
            's_maxage' => 300,
            'stale_while_revalidate' => 600,
        ]);
        $response->setEtag(md5($response->getContent()));
        $response->isNotModified($request);

        return $response;
    }
}
