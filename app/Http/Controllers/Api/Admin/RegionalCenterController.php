<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\RegionalCenter;
use Illuminate\Http\Request;

class RegionalCenterController extends AdminController
{
    public function index()
    {
        return response()->json([
            'data' => RegionalCenter::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $center = RegionalCenter::create($this->validated($request));
        $this->clearPublicCache();

        return response()->json(['message' => 'Regional center created.', 'data' => $center], 201);
    }

    public function update(Request $request, RegionalCenter $regionalCenter)
    {
        $regionalCenter->update($this->validated($request));
        $this->clearPublicCache();

        return response()->json(['message' => 'Regional center updated.', 'data' => $regionalCenter]);
    }

    public function destroy(RegionalCenter $regionalCenter)
    {
        $regionalCenter->delete();
        $this->clearPublicCache();

        return response()->json(['message' => 'Regional center deleted.']);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'director_name' => ['nullable', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'rc_no' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer'],
            'status' => ['nullable', 'boolean'],
        ]);

        $data['status'] = $request->boolean('status', true);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
