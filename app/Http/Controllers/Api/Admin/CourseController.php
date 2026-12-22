<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CourseController extends AdminController
{
    public function index()
    {
        return response()->json([
            'data' => Course::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'courses');
        }

        $course = Course::create($data);
        $this->clearPublicCache();

        return response()->json(['message' => 'Course created.', 'data' => $course], 201);
    }

    public function update(Request $request, Course $course)
    {
        $data = $this->validated($request, $course->id);

        if ($request->hasFile('image')) {
            $this->deleteUploadedFile($course->image);
            $data['image'] = $this->uploadImage($request->file('image'), 'courses');
        }

        $course->update($data);
        $this->clearPublicCache();

        return response()->json(['message' => 'Course updated.', 'data' => $course]);
    }

    public function destroy(Course $course)
    {
        $this->deleteUploadedFile($course->image);
        $course->delete();
        $this->clearPublicCache();

        return response()->json(['message' => 'Course deleted.']);
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('courses', 'slug')->ignore($ignoreId)],
            'course_code' => ['nullable', 'string', 'max:50'],
            'minimum_qualification' => ['nullable', 'string', 'max:100'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'duration' => ['nullable', 'string', 'max:100'],
            'fee' => ['nullable', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'max:4096'],
            'status' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        unset($data['image']);
        $data['slug'] = ! empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['title']);
        $data['status'] = $request->boolean('status', true);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
