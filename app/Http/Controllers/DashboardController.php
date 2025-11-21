<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Dashboard home
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total_reports' => Report::where('organization_id', $user->organization_id)->count(),
            'pending_reports' => Report::where('organization_id', $user->organization_id)
                ->where('status', 'pending')->count(),
            'urgent_reports' => Report::where('organization_id', $user->organization_id)
                ->urgent()->count(),
            'my_assigned' => Report::where('assigned_to', $user->id)->count(),
        ];

        $recentReports = Report::where('organization_id', $user->organization_id)
            ->with('assignedUser')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $urgentReports = Report::where('organization_id', $user->organization_id)
            ->urgent()
            ->with('assignedUser')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact('stats', 'recentReports', 'urgentReports'));
    }

    // List all reports
    public function reports(Request $request)
    {
        $user = auth()->user();

        $query = Report::where('organization_id', $user->organization_id)
            ->with(['assignedUser', 'caseNotes', 'referrals']);

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        if ($request->filled('abuse_type')) {
            $query->where('abuse_type', $request->abuse_type);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('reference_number', 'like', '%' . $request->search . '%')
                  ->orWhere('survivor_name', 'like', '%' . $request->search . '%')
                  ->orWhere('incident_description', 'like', '%' . $request->search . '%');
            });
        }

        $reports = $query->orderBy('created_at', 'desc')->paginate(20);
        $staffMembers = User::where('organization_id', $user->organization_id)
            ->where('is_active', true)
            ->get();

        return view('dashboard.reports', compact('reports', 'staffMembers'));
    }

    // Show single report
    public function show(Report $report)
    {
        $user = auth()->user();

        if ($report->organization_id !== $user->organization_id) {
            abort(403, 'Unauthorized access to this report.');
        }

        $report->load(['assignedUser', 'caseNotes.user', 'referrals']);

        $staffMembers = User::where('organization_id', $user->organization_id)
            ->where('is_active', true)
            ->get();

        return view('dashboard.show', compact('report', 'staffMembers'));
    }

    // Assign report
    public function assign(Request $request, Report $report)
    {
        $user = auth()->user();

        if ($report->organization_id !== $user->organization_id) {
            abort(403);
        }

        $request->validate([
            'assigned_to' => 'required|exists:users,id'
        ]);

        $report->assignTo(User::find($request->assigned_to));

        return back()->with('success', 'Report assigned successfully.');
    }

    // Update status
    public function updateStatus(Request $request, Report $report)
    {
        $user = auth()->user();

        if ($report->organization_id !== $user->organization_id) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,in_progress,resolved,closed'
        ]);

        $report->update(['status' => $request->status]);

        return back()->with('success', 'Status updated successfully.');
    }

    // Update priority
    public function updatePriority(Request $request, Report $report)
    {
        $user = auth()->user();

        if ($report->organization_id !== $user->organization_id) {
            abort(403);
        }

        $request->validate([
            'priority' => 'required|in:low,medium,high,urgent'
        ]);

        $report->update(['priority' => $request->priority]);

        return back()->with('success', 'Priority updated successfully.');
    }
}
