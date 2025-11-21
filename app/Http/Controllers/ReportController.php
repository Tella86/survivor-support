<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    // Show report form
    public function create()
    {
        $organizations = Organization::where('is_active', true)->get();
        return view('reports.create', compact('organizations'));
    }

    // Store new report
    public function store(Request $request)
    {
        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'abuse_type' => 'required|in:physical,sexual,emotional,financial,digital,other',
            'incident_description' => 'required|string|min:20',
            'incident_date' => 'nullable|date|before_or_equal:today',
            'incident_location' => 'nullable|string',
            'ongoing' => 'boolean',
            'survivor_name' => 'nullable|string',
            'survivor_phone' => 'nullable|string',
            'survivor_email' => 'nullable|email',
            'survivor_age' => 'nullable|integer|min:1|max:120',
            'survivor_gender' => 'nullable|in:male,female,non_binary,prefer_not_to_say',
            'perpetrator_name' => 'nullable|string',
            'perpetrator_details' => 'nullable|string',
            'relationship_to_survivor' => 'nullable|in:intimate_partner,ex_partner,family_member,friend,acquaintance,stranger,other',
            'attachments.*' => 'nullable|file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx',
            'police_report_filed' => 'boolean',
            'police_report_number' => 'nullable|string',
            'support_needed' => 'nullable|array',
            'immediate_danger' => 'boolean',
            'additional_notes' => 'nullable|string',
            'anonymous' => 'boolean',
            'consent_statement' => 'required|accepted',
        ]);

        // Handle file uploads
        if ($request->hasFile('attachments')) {
            $filePaths = [];
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('reports/attachments', 'private');
                $filePaths[] = $path;
            }
            $validated['attachments'] = $filePaths;
        }

        // Set priority based on immediate danger
        $validated['priority'] = $validated['immediate_danger'] ?? false ? 'urgent' : 'medium';
        $validated['ip_address'] = $request->ip();

        $report = Report::create($validated);

        return redirect()->route('reports.confirmation', $report->reference_number)
            ->with('success', 'Your report has been submitted successfully.');
    }

    // Show confirmation page
    public function confirmation($referenceNumber)
    {
        $report = Report::where('reference_number', $referenceNumber)->firstOrFail();
        return view('reports.confirmation', compact('report'));
    }

    // Show tracking form
    public function trackForm()
    {
        return view('reports.track-form');
    }

    // Track report status
    public function track(Request $request)
    {
        $request->validate([
            'reference_number' => 'required|string'
        ]);

        $report = Report::where('reference_number', $request->reference_number)->first();

        if (!$report) {
            return back()->with('error', 'Report not found. Please check your reference number.');
        }

        return view('reports.track', compact('report'));
    }
}
