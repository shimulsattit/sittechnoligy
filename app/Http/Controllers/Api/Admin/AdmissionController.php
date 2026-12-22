<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\AdmissionApplication;
use Illuminate\Http\Request;

class AdmissionController extends AdminController
{
    public function index(Request $request)
    {
        $query = AdmissionApplication::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        return response()->json(['data' => $query->limit(200)->get()]);
    }

    public function update(Request $request, AdmissionApplication $admission)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
        ]);

        $admission->update($data);

        return response()->json(['message' => 'Application updated.', 'data' => $admission]);
    }

    public function destroy(AdmissionApplication $admission)
    {
        $admission->delete();

        return response()->json(['message' => 'Application deleted.']);
    }
}
