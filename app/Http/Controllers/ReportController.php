<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'reportable_type' => 'required|string|in:App\Models\Listing,App\Models\BusinessProfile,App\Models\User',
            'reportable_id' => 'required|integer',
            'reason' => 'required|string|in:spam,inappropriate,fake,scam,other',
            'description' => 'nullable|string|max:1000',
        ]);

        $modelClass = $request->reportable_type;
        $model = $modelClass::find($request->reportable_id);

        if (!$model) {
            return back()->with('error', 'Invalid report target.');
        }

        // Check if user already reported this
        $existingReport = Report::where('reportable_type', $modelClass)
            ->where('reportable_id', $request->reportable_id)
            ->where('reporter_id', auth()->id())
            ->where('status', 'pending')
            ->first();

        if ($existingReport) {
            return back()->with('error', 'You have already reported this.');
        }

        // Rate limiting - max 10 reports per day per IP
        $recentReports = Report::where('ip_address', $request->ip())
            ->where('created_at', '>', now()->subDay())
            ->count();

        if ($recentReports >= 10) {
            return back()->with('error', 'Too many reports. Please try again later.');
        }

        $report = Report::create([
            'reportable_type' => $modelClass,
            'reportable_id' => $request->reportable_id,
            'reporter_id' => auth()->id(),
            'reason' => $request->reason,
            'description' => $request->description,
            'ip_address' => $request->ip(),
            'status' => 'pending',
        ]);

        return back()->with('success', 'Thank you for your report. Our team will review it shortly.');
    }
}
