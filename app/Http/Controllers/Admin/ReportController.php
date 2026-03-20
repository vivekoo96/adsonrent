<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Report::with(['reporter', 'reportable'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', 'pending');
        }

        if ($request->filled('reason')) {
            $query->where('reason', $request->reason);
        }

        $reports = $query->paginate(20);
        $pendingCount = Report::where('status', 'pending')->count();

        return view('admin.reports.index', compact('reports', 'pendingCount'));
    }

    public function resolve(Request $request, Report $report)
    {
        $request->validate(['notes' => 'nullable|string|max:500']);
        $report->resolve($request->input('notes', 'Resolved by admin.'), auth()->id());

        return back()->with('success', 'Report marked as resolved.');
    }

    public function dismiss(Request $request, Report $report)
    {
        $request->validate(['notes' => 'nullable|string|max:500']);
        $report->dismiss($request->input('notes', 'Dismissed by admin.'), auth()->id());

        return back()->with('success', 'Report dismissed.');
    }
}
