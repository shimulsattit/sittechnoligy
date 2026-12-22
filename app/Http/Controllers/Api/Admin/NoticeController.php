<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Notice;
use Illuminate\Http\Request;

class NoticeController extends AdminController
{
    public function index()
    {
        return response()->json([
            'data' => Notice::orderByDesc('notice_date')->orderByDesc('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $notice = Notice::create($this->validated($request));
        $this->clearPublicCache();

        return response()->json(['message' => 'Notice created.', 'data' => $notice], 201);
    }

    public function update(Request $request, Notice $notice)
    {
        $notice->update($this->validated($request));
        $this->clearPublicCache();

        return response()->json(['message' => 'Notice updated.', 'data' => $notice]);
    }

    public function destroy(Notice $notice)
    {
        $notice->delete();
        $this->clearPublicCache();

        return response()->json(['message' => 'Notice deleted.']);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['nullable', 'string'],
            'notice_date' => ['nullable', 'date'],
            'status' => ['nullable', 'boolean'],
        ]);

        $data['status'] = $request->boolean('status', true);
        $data['notice_date'] = $data['notice_date'] ?? now()->toDateString();

        return $data;
    }
}
