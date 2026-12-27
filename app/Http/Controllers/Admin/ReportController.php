<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Services\Admin\ReportService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;

class ReportController extends Controller
{
    public function index(Request $request, ReportService $service)
    {
        $filters = $request->only(['status', 'type', 'search']);

        return view('admin.reports.index', [
            'reports' => $service->paginate($filters),
            'filters' => $filters,
        ]);
    }

    public function delete(Report $report, ReportService $service)
    {
        $service->delete($report);

        toastr()->success('report deleted', ['timeOut' => 1000]);

        return back();
    }

    public function status(Request $request, Report $report, ReportService $service)
    {
        try {
            $fields = $request->validate([
                'status' => ['required', new Enum(ReportStatus::class)],
            ]);

            $report = $service->updateStatus($report, ReportStatus::from($fields['status']));

            return response()->json([
                'updated' => true,
                'message' => "Status {$report->status->value}",
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'updated' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
