<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Course; // <-- Tambahan untuk Course
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    // ==========================================
    // 1. EXPORT ENROLLMENT (Yang sudah ada)
    // ==========================================
    private function getFilteredData(Request $request)
    {
        $query = Enrollment::with(['participant', 'course']);

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return $query->latest()->get();
    }

    public function exportCsv(Request $request)
    {
        $enrollments = $this->getFilteredData($request);
        $fileName = 'laporan-enrollment-' . date('Y-m-d') . '.csv';

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['No', 'Nama Peserta', 'Email', 'Course', 'Tanggal Mulai', 'Status', 'Tanggal Daftar'];

        $callback = function() use($enrollments, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($enrollments as $index => $enrollment) {
                fputcsv($file, [
                    $index + 1,
                    $enrollment->participant->name,
                    $enrollment->participant->email,
                    $enrollment->course->name,
                    $enrollment->course->start_date->format('d/m/Y'),
                    $enrollment->status,
                    $enrollment->created_at->format('d/m/Y')
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $enrollments = $this->getFilteredData($request);
        $pdf = Pdf::loadView('exports.enrollment-pdf', compact('enrollments'));
        return $pdf->download('laporan-enrollment-' . date('Y-m-d') . '.pdf');
    }

    // ==========================================
    // 2. EXPORT COURSE (Tambahan UAS P16)
    // ==========================================
    public function exportCourseCsv()
    {
        $courses = Course::all();
        $fileName = 'data-course-' . date('Y-m-d') . '.csv';
        
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
        ];
        
        $callback = function() use($courses) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Kode', 'Nama', 'Biaya', 'Kuota', 'Status']);
            foreach ($courses as $c) {
                fputcsv($file, [$c->code, $c->name, $c->fee, $c->quota, $c->status]);
            }
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    public function exportCoursePdf()
    {
        $courses = Course::all();
        $pdf = Pdf::loadView('exports.course-pdf', compact('courses'));
        return $pdf->download('data-course-' . date('Y-m-d') . '.pdf');
    }
}