<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\StudentResult;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ResultController extends AdminController
{
    /** CSV columns, in order. The header row of an import file must use these names. */
    public const COLUMNS = [
        'registration_number', 'roll_no', 'student_name', 'father_name',
        'mother_name', 'cgpa', 'subject', 'course_duration',
        'passing_year', 'date_of_birth', 'address',
    ];

    public function index(Request $request)
    {
        $query = StudentResult::query()->orderByDesc('id');

        if ($request->filled('search')) {
            $term = trim($request->input('search'));
            $query->where(function ($q) use ($term) {
                $q->where('registration_number', 'like', "%{$term}%")
                    ->orWhere('roll_no', 'like', "%{$term}%")
                    ->orWhere('student_name', 'like', "%{$term}%");
            });
        }

        return response()->json(['data' => $query->paginate(50)]);
    }

    public function store(Request $request)
    {
        $result = StudentResult::create($this->validated($request));

        return response()->json(['message' => 'Result added.', 'data' => $result], 201);
    }

    public function update(Request $request, StudentResult $result)
    {
        $result->update($this->validated($request, $result->id));

        return response()->json(['message' => 'Result updated.', 'data' => $result]);
    }

    public function destroy(StudentResult $result)
    {
        $result->delete();

        return response()->json(['message' => 'Result deleted.']);
    }

    /** Download a sample CSV template with the correct header row. */
    public function template()
    {
        $rows = [
            self::COLUMNS,
            ['SIT-2026-0001', '101', 'Sample Student', 'Father Name', 'Mother Name', '3.85', 'Office Application', '3 Months', '2026', '2005-01-15', 'Katakhali, Rajshahi'],
        ];

        $csv = '';
        foreach ($rows as $row) {
            $csv .= implode(',', array_map(
                fn ($v) => '"' . str_replace('"', '""', $v) . '"',
                $row
            )) . "\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="student-results-template.csv"',
        ]);
    }

    /**
     * Import results from a CSV file.
     * Existing rows with the same registration_number are updated,
     * new ones are inserted. Returns counts and per-row errors.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:10240'],
        ]);

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        if ($handle === false) {
            return response()->json(['message' => 'Could not read the uploaded file.'], 422);
        }

        // Strip UTF-8 BOM if present (Excel often adds one).
        $header = fgetcsv($handle);
        if ($header === false) {
            fclose($handle);

            return response()->json(['message' => 'The CSV file is empty.'], 422);
        }
        $header = array_map(
            fn ($h) => strtolower(trim(str_replace("\xEF\xBB\xBF", '', (string) $h))),
            $header
        );

        if (! in_array('registration_number', $header, true) || ! in_array('student_name', $header, true)) {
            fclose($handle);

            return response()->json([
                'message' => 'CSV header must include at least registration_number and student_name. Download the sample template.',
            ], 422);
        }

        $created = 0;
        $updated = 0;
        $errors = [];
        $line = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $line++;
            if (count(array_filter($row, fn ($v) => trim((string) $v) !== '')) === 0) {
                continue; // skip blank lines
            }

            $data = [];
            foreach ($header as $i => $column) {
                if (in_array($column, self::COLUMNS, true)) {
                    $value = trim((string) ($row[$i] ?? ''));
                    $data[$column] = $value === '' ? null : $value;
                }
            }

            if (empty($data['registration_number']) || empty($data['student_name'])) {
                $errors[] = "Line {$line}: registration_number and student_name are required.";
                continue;
            }

            if (! empty($data['date_of_birth'])) {
                $ts = strtotime($data['date_of_birth']);
                $data['date_of_birth'] = $ts ? date('Y-m-d', $ts) : null;
            }

            $existing = StudentResult::where('registration_number', $data['registration_number'])->first();
            if ($existing) {
                $existing->update($data);
                $updated++;
            } else {
                StudentResult::create($data);
                $created++;
            }
        }

        fclose($handle);

        return response()->json([
            'message' => "Import finished: {$created} added, {$updated} updated.",
            'data' => ['created' => $created, 'updated' => $updated, 'errors' => $errors],
        ]);
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'registration_number' => ['required', 'string', 'max:100', Rule::unique('student_results', 'registration_number')->ignore($ignoreId)],
            'roll_no' => ['nullable', 'string', 'max:100'],
            'student_name' => ['required', 'string', 'max:255'],
            'father_name' => ['nullable', 'string', 'max:255'],
            'mother_name' => ['nullable', 'string', 'max:255'],
            'cgpa' => ['nullable', 'string', 'max:20'],
            'subject' => ['nullable', 'string', 'max:255'],
            'course_duration' => ['nullable', 'string', 'max:100'],
            'passing_year' => ['nullable', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
