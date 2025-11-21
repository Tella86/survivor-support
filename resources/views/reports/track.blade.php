<!-- ============================================ -->
<!-- VIEW 5: TRACK REPORT STATUS -->
<!-- File: resources/views/reports/track.blade.php -->
<!-- ============================================ -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Status - Survivor Support</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen py-12">
        <div class="max-w-3xl mx-auto px-6">
            <a href="{{ route('reports.track.form') }}" class="text-indigo-600 hover:underline mb-4 inline-block">&larr; Track Another Report</a>

            <div class="bg-white rounded-lg shadow-lg p-8">
                <!-- Header -->
                <div class="mb-8">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900 mb-2">Report Status</h1>
                            <p class="text-lg text-gray-600">Reference: <span class="font-mono font-semibold">{{ $report->reference_number }}</span></p>
                        </div>
                        <div>
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'in_progress' => 'bg-blue-100 text-blue-800',
                                    'resolved' => 'bg-green-100 text-green-800',
                                    'closed' => 'bg-gray-100 text-gray-800',
                                ];
                                $priorityColors = [
                                    'urgent' => 'bg-red-100 text-red-800',
                                    'high' => 'bg-orange-100 text-orange-800',
                                    'medium' => 'bg-yellow-100 text-yellow-800',
                                    'low' => 'bg-green-100 text-green-800',
                                ];
                            @endphp
                            <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $statusColors[$report->status] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst(str_replace('_', ' ', $report->status)) }}
                            </span>
                        </div>
                    </div>

                    @if($report->immediate_danger)
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                        <p class="text-sm text-red-800 font-semibold">⚠️ This report is marked as urgent and is being prioritized.</p>
                    </div>
                    @endif
                </div>

                <!-- Timeline -->
                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Case Timeline</h2>
                    <div class="space-y-4">
                        <!-- Report Submitted -->
                        <div class="flex">
                            <div class="flex-shrink-0 w-10 h-10 bg-indigo-600 rounded-full flex items-center justify-center text-white font-bold">
                                ✓
                            </div>
                            <div class="ml-4 flex-1">
                                <p class="font-semibold text-gray-900">Report Submitted</p>
                                <p class="text-sm text-gray-600">{{ $report->created_at->format('M d, Y h:i A') }}</p>
                            </div>
                        </div>

                        @if($report->assigned_to)
                        <!-- Assigned -->
                        <div class="flex">
                            <div class="flex-shrink-0 w-10 h-10 bg-indigo-600 rounded-full flex items-center justify-center text-white font-bold">
                                ✓
                            </div>
                            <div class="ml-4 flex-1">
                                <p class="font-semibold text-gray-900">Assigned to Case Manager</p>
                                <p class="text-sm text-gray-600">{{ $report->assigned_at->format('M d, Y h:i A') }}</p>
                            </div>
                        </div>
                        @endif

                        @if($report->status === 'in_progress')
                        <!-- In Progress -->
                        <div class="flex">
                            <div class="flex-shrink-0 w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                                ↻
                            </div>
                            <div class="ml-4 flex-1">
                                <p class="font-semibold text-gray-900">Case In Progress</p>
                                <p class="text-sm text-gray-600">Our team is actively working on your case</p>
                            </div>
                        </div>
                        @endif

                        @if($report->status === 'resolved' || $report->status === 'closed')
                        <!-- Resolved -->
                        <div class="flex">
                            <div class="flex-shrink-0 w-10 h-10 bg-green-600 rounded-full flex items-center justify-center text-white font-bold">
                                ✓
                            </div>
                            <div class="ml-4 flex-1">
                                <p class="font-semibold text-gray-900">Case {{ ucfirst($report->status) }}</p>
                                <p class="text-sm text-gray-600">{{ $report->updated_at->format('M d, Y h:i A') }}</p>
                            </div>
                        </div>
                        @endif

                        @if($report->status === 'pending')
                        <!-- Pending -->
                        <div class="flex">
                            <div class="flex-shrink-0 w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center text-gray-600 font-bold">
                                ...
                            </div>
                            <div class="ml-4 flex-1">
                                <p class="font-semibold text-gray-600">Awaiting Review</p>
                                <p class="text-sm text-gray-500">Your report will be reviewed within 24 hours</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Case Notes (visible to survivor) -->
                @if($report->caseNotes->where('visible_to_survivor', true)->count() > 0)
                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Updates</h2>
                    <div class="space-y-4">
                        @foreach($report->caseNotes->where('visible_to_survivor', true) as $note)
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-start mb-2">
                                <span class="text-sm font-semibold text-gray-900">{{ $note->user->name }}</span>
                                <span class="text-sm text-gray-500">{{ $note->created_at->format('M d, Y') }}</span>
                            </div>
                            <p class="text-gray-700">{{ $note->note }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Support Information -->
                <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-6">
                    <h3 class="font-bold text-gray-900 mb-2">Need Additional Support?</h3>
                    <p class="text-sm text-gray-700 mb-4">
                        @if(!$report->anonymous && $report->survivor_email)
                            We'll contact you at {{ $report->survivor_email }} with updates.
                        @else
                            Check back here for updates on your report status.
                        @endif
                    </p>
                    <div class="text-sm text-gray-600">
                        <p><strong>Emergency:</strong> 999 or 112</p>
                        <p><strong>Helpline:</strong> 1195</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
