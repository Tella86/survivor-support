
<!-- ============================================ -->
<!-- VIEW 6: DASHBOARD HOME -->
<!-- File: resources/views/dashboard/index.blade.php -->
<!-- ============================================ -->

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-600 mb-1">Total Reports</div>
                    <div class="text-3xl font-bold text-gray-900">{{ $stats['total_reports'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-600 mb-1">Pending</div>
                    <div class="text-3xl font-bold text-yellow-600">{{ $stats['pending_reports'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-600 mb-1">Urgent</div>
                    <div class="text-3xl font-bold text-red-600">{{ $stats['urgent_reports'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-600 mb-1">My Assigned</div>
                    <div class="text-3xl font-bold text-indigo-600">{{ $stats['my_assigned'] }}</div>
                </div>
            </div>

            <!-- Urgent Reports -->
            @if($urgentReports->count() > 0)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">⚠️ Urgent Reports</h3>
                    <div class="space-y-3">
                        @foreach($urgentReports as $report)
                        <a href="{{ route('dashboard.reports.show', $report) }}" class="block hover:bg-gray-50 p-4 rounded-lg border border-red-200">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="font-semibold text-gray-900">{{ $report->reference_number }}</div>
                                    <div class="text-sm text-gray-600">{{ ucfirst($report->abuse_type) }} - {{ $report->created_at->diffForHumans() }}</div>
                                </div>
                                <div>
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">Urgent</span>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Recent Reports -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold text-gray-900">Recent Reports</h3>
                        <a href="{{ route('dashboard.reports') }}" class="text-indigo-600 hover:underline text-sm">View All</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Reference</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Priority</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Assigned</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($recentReports as $report)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3">
                                        <a href="{{ route('dashboard.reports.show', $report) }}" class="text-indigo-600 hover:underline font-medium">
                                            {{ $report->reference_number }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-700">{{ ucfirst($report->abuse_type) }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                                            {{ $report->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                            {{ $report->status === 'in_progress' ? 'bg-blue-100 text-blue-800' : '' }}
                                            {{ $report->status === 'resolved' ? 'bg-green-100 text-green-800' : '' }}">
                                            {{ ucfirst(str_replace('_', ' ', $report->status)) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                                            {{ $report->priority === 'urgent' ? 'bg-red-100 text-red-800' : '' }}
                                            {{ $report->priority === 'high' ? 'bg-orange-100 text-orange-800' : '' }}
                                            {{ $report->priority === 'medium' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                            {{ $report->priority === 'low' ? 'bg-green-100 text-green-800' : '' }}">
                                            {{ ucfirst($report->priority) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-700">
                                        {{ $report->assignedUser ? $report->assignedUser->name : 'Unassigned' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $report->created_at->format('M d, Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
