<!-- ============================================ -->
<!-- VIEW 8: SINGLE REPORT DETAIL VIEW -->
<!-- File: resources/views/dashboard/show.blade.php -->
<!-- ============================================ -->

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Report: {{ $report->reference_number }}
            </h2>
            <a href="{{ route('dashboard.reports') }}" class="text-indigo-600 hover:underline text-sm">
                &larr; Back to Reports
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg p-4 mb-6">
                {{ session('success') }}
            </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Report Details -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-6">
                                <div>
                                    <h3 class="text-2xl font-bold text-gray-900">{{ $report->reference_number }}</h3>
                                    <p class="text-sm text-gray-600">Submitted {{ $report->created_at->format('M d, Y h:i A') }}</p>
                                </div>
                                <div class="flex gap-2">
                                    <span class="px-3 py-1 rounded-full text-sm font-semibold
                                        {{ $report->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        {{ $report->status === 'in_progress' ? 'bg-blue-100 text-blue-800' : '' }}
                                        {{ $report->status === 'resolved' ? 'bg-green-100 text-green-800' : '' }}
                                        {{ $report->status === 'closed' ? 'bg-gray-100 text-gray-800' : '' }}">
                                        {{ ucfirst(str_replace('_', ' ', $report->status)) }}
                                    </span>
                                    <span class="px-3 py-1 rounded-full text-sm font-semibold
                                        {{ $report->priority === 'urgent' ? 'bg-red-100 text-red-800' : '' }}
                                        {{ $report->priority === 'high' ? 'bg-orange-100 text-orange-800' : '' }}
                                        {{ $report->priority === 'medium' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        {{ $report->priority === 'low' ? 'bg-green-100 text-green-800' : '' }}">
                                        {{ ucfirst($report->priority) }}
                                    </span>
                                </div>
                            </div>

                            @if($report->immediate_danger)
                            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                                <p class="text-sm text-red-800 font-semibold">⚠️ Survivor indicated immediate danger</p>
                            </div>
                            @endif

                            <div class="space-y-4">
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-2">Abuse Type</h4>
                                    <p class="text-gray-700">{{ ucfirst(str_replace('_', ' ', $report->abuse_type)) }}</p>
                                </div>

                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-2">Incident Description</h4>
                                    <p class="text-gray-700 whitespace-pre-wrap">{{ $report->incident_description }}</p>
                                </div>

                                @if($report->incident_date)
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-2">Incident Date</h4>
                                    <p class="text-gray-700">{{ $report->incident_date->format('F d, Y') }}</p>
                                </div>
                                @endif

                                @if($report->incident_location)
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-2">Location</h4>
                                    <p class="text-gray-700">{{ $report->incident_location }}</p>
                                </div>
                                @endif

                                @if($report->relationship_to_survivor)
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-2">Relationship to Perpetrator</h4>
                                    <p class="text-gray-700">{{ ucfirst(str_replace('_', ' ', $report->relationship_to_survivor)) }}</p>
                                </div>
                                @endif

                                @if($report->support_needed && count($report->support_needed) > 0)
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-2">Support Needed</h4>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($report->support_needed as $support)
                                            <span class="px-3 py-1 bg-indigo-100 text-indigo-800 text-sm rounded-full">
                                                {{ ucfirst($support) }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                                @endif

                                @if($report->police_report_filed)
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-2">Police Report</h4>
                                    <p class="text-gray-700">
                                        Filed: Yes
                                        @if($report->police_report_number)
                                            <br>Report #: {{ $report->police_report_number }}
                                        @endif
                                    </p>
                                </div>
                                @endif

                                @if($report->additional_notes)
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-2">Additional Notes</h4>
                                    <p class="text-gray-700 whitespace-pre-wrap">{{ $report->additional_notes }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Survivor Information -->
                    @if(!$report->anonymous)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Survivor Information</h3>
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div>
                                    <p class="text-gray-600">Name</p>
                                    <p class="font-semibold text-gray-900">{{ $report->survivor_name ?? 'Not provided' }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600">Email</p>
                                    <p class="font-semibold text-gray-900">{{ $report->survivor_email ?? 'Not provided' }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600">Phone</p>
                                    <p class="font-semibold text-gray-900">{{ $report->survivor_phone ?? 'Not provided' }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600">Age</p>
                                    <p class="font-semibold text-gray-900">{{ $report->survivor_age ?? 'Not provided' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <p class="text-sm text-yellow-800">🔒 This report was submitted anonymously</p>
                    </div>
                    @endif

                    <!-- Case Notes -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Case Notes</h3>

                            <!-- Add Note Form -->
                            <form action="{{ route('dashboard.notes.store', $report) }}" method="POST" class="mb-6">
                                @csrf
                                <div class="mb-4">
                                    <textarea name="note" rows="3" required placeholder="Add a case note..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"></textarea>
                                </div>
                                <div class="flex gap-4 items-center">
                                    <select name="type" required class="px-4 py-2 border border-gray-300 rounded-lg">
                                        <option value="general">General</option>
                                        <option value="follow_up">Follow-up</option>
                                        <option value="referral">Referral</option>
                                        <option value="resolution">Resolution</option>
                                    </select>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="visible_to_survivor" value="1" class="mr-2">
                                        <span class="text-sm text-gray-700">Visible to survivor</span>
                                    </label>
                                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-indigo-700">
                                        Add Note
                                    </button>
                                </div>
                            </form>

                            <!-- Notes List -->
                            <div class="space-y-3">
                                @forelse($report->caseNotes as $note)
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <span class="font-semibold text-gray-900">{{ $note->user->name }}</span>
                                            <span class="text-sm text-gray-500 ml-2">{{ $note->created_at->diffForHumans() }}</span>
                                            @if($note->visible_to_survivor)
                                                <span class="ml-2 text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Visible to survivor</span>
                                            @endif
                                        </div>
                                        @if($note->user_id === auth()->id() || auth()->user()->isAdmin())
                                        <form action="{{ route('dashboard.notes.destroy', $note) }}" method="POST" onsubmit="return confirm('Delete this note?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Delete</button>
                                        </form>
                                        @endif
                                    </div>
                                    <p class="text-gray-700">{{ $note->note }}</p>
                                    <p class="text-xs text-gray-500 mt-2">Type: {{ ucfirst($note->type) }}</p>
                                </div>
                                @empty
                                <p class="text-gray-500 text-sm text-center py-4">No case notes yet</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Referrals -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Referrals</h3>

                            <!-- Add Referral Form -->
                            <form action="{{ route('dashboard.referrals.store', $report) }}" method="POST" class="mb-6">
                                @csrf
                                <div class="grid grid-cols-2 gap-4 mb-4">
                                    <input type="text" name="organization_name" required placeholder="Organization name" class="px-4 py-2 border border-gray-300 rounded-lg">
                                    <select name="service_type" required class="px-4 py-2 border border-gray-300 rounded-lg">
                                        <option value="">Service type</option>
                                        <option value="legal">Legal</option>
                                        <option value="medical">Medical</option>
                                        <option value="counseling">Counseling</option>
                                        <option value="shelter">Shelter</option>
                                        <option value="financial">Financial</option>
                                        <option value="other">Other</option>
                                    </select>
                                    <input type="text" name="contact_person" placeholder="Contact person" class="px-4 py-2 border border-gray-300 rounded-lg">
                                    <input type="text" name="contact_phone" placeholder="Phone" class="px-4 py-2 border border-gray-300 rounded-lg">
                                    <input type="email" name="contact_email" placeholder="Email" class="px-4 py-2 border border-gray-300 rounded-lg">
                                </div>
                                <textarea name="notes" rows="2" placeholder="Notes (optional)" class="w-full px-4 py-2 border border-gray-300 rounded-lg mb-4"></textarea>
                                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-indigo-700">
                                    Add Referral
                                </button>
                            </form>

                            <!-- Referrals List -->
                            <div class="space-y-3">
                                @forelse($report->referrals as $referral)
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <h4 class="font-semibold text-gray-900">{{ $referral->organization_name }}</h4>
                                            <p class="text-sm text-gray-600">{{ ucfirst($referral->service_type) }} services</p>
                                        </div>
                                        <form action="{{ route('dashboard.referrals.status', $referral) }}" method="POST" class="flex gap-2">
                                            @csrf
                                            <select name="status" onchange="this.form.submit()" class="text-sm px-3 py-1 border border-gray-300 rounded">
                                                <option value="pending" {{ $referral->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="contacted" {{ $referral->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
                                                <option value="accepted" {{ $referral->status === 'accepted' ? 'selected' : '' }}>Accepted</option>
                                                <option value="declined" {{ $referral->status === 'declined' ? 'selected' : '' }}>Declined</option>
                                                <option value="completed" {{ $referral->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                            </select>
                                        </form>
                                    </div>
                                    @if($referral->contact_person || $referral->contact_phone || $referral->contact_email)
                                    <div class="text-sm text-gray-600 mb-2">
                                        @if($referral->contact_person)<p>Contact: {{ $referral->contact_person }}</p>@endif
                                        @if($referral->contact_phone)<p>Phone: {{ $referral->contact_phone }}</p>@endif
                                        @if($referral->contact_email)<p>Email: {{ $referral->contact_email }}</p>@endif
                                    </div>
                                    @endif
                                    @if($referral->notes)
                                    <p class="text-sm text-gray-700 mb-2">{{ $referral->notes }}</p>
                                    @endif
                                    <p class="text-xs text-gray-500">Referred: {{ $referral->referred_at->format('M d, Y') }}</p>
                                </div>
                                @empty
                                <p class="text-gray-500 text-sm text-center py-4">No referrals yet</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Quick Actions -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h3>

                            <!-- Assign Report -->
                            <form action="{{ route('dashboard.reports.assign', $report) }}" method="POST" class="mb-4">
                                @csrf
                                <label class="block text-sm font-medium text-gray-700 mb-2">Assign To</label>
                                <select name="assigned_to" required class="w-full px-3 py-2 border border-gray-300 rounded-lg mb-2">
                                    <option value="">-- Select Staff --</option>
                                    @foreach($staffMembers as $staff)
                                        <option value="{{ $staff->id }}" {{ $report->assigned_to == $staff->id ? 'selected' : '' }}>
                                            {{ $staff->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="w-full bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-indigo-700">
                                    Assign
                                </button>
                            </form>

                            <!-- Update Status -->
                            <form action="{{ route('dashboard.reports.status', $report) }}" method="POST" class="mb-4">
                                @csrf
                                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                <select name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg mb-2">
                                    <option value="pending" {{ $report->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="in_progress" {{ $report->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="resolved" {{ $report->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                                    <option value="closed" {{ $report->status === 'closed' ? 'selected' : '' }}>Closed</option>
                                </select>
                                <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700">
                                    Update Status
                                </button>
                            </form>

                            <!-- Update Priority -->
                            <form action="{{ route('dashboard.reports.priority', $report) }}" method="POST">
                                @csrf
                                <label class="block text-sm font-medium text-gray-700 mb-2">Priority</label>
                                <select name="priority" required class="w-full px-3 py-2 border border-gray-300 rounded-lg mb-2">
                                    <option value="low" {{ $report->priority === 'low' ? 'selected' : '' }}>Low</option>
                                    <option value="medium" {{ $report->priority === 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="high" {{ $report->priority === 'high' ? 'selected' : '' }}>High</option>
                                    <option value="urgent" {{ $report->priority === 'urgent' ? 'selected' : '' }}>Urgent</option>
                                </select>
                                <button type="submit" class="w-full bg-orange-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-orange-700">
                                    Update Priority
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Report Info -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Report Info</h3>
                            <div class="space-y-3 text-sm">
                                <div>
                                    <p class="text-gray-600">Submitted</p>
                                    <p class="font-semibold text-gray-900">{{ $report->created_at->format('M d, Y h:i A') }}</p>
                                    <p class="text-xs text-gray-500">{{ $report->created_at->diffForHumans() }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600">Last Updated</p>
                                    <p class="font-semibold text-gray-900">{{ $report->updated_at->format('M d, Y h:i A') }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600">Ongoing Situation</p>
                                    <p class="font-semibold text-gray-900">{{ $report->ongoing ? 'Yes' : 'No' }}</p>
                                </div>
                                @if($report->assigned_to)
                                <div>
                                    <p class="text-gray-600">Assigned To</p>
                                    <p class="font-semibold text-gray-900">{{ $report->assignedUser->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $report->assigned_at->diffForHumans() }}</p>
                                </div>
                                @endif
                                <div>
                                    <p class="text-gray-600">Case Notes</p>
                                    <p class="font-semibold text-gray-900">{{ $report->caseNotes->count() }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600">Referrals</p>
                                    <p class="font-semibold text-gray-900">{{ $report->referrals->count() }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Emergency Contacts -->
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <h3 class="font-bold text-red-900 mb-2 text-sm">Emergency Contacts</h3>
                        <div class="text-xs text-red-800 space-y-1">
                            <p><strong>Police:</strong> 999 / 112</p>
                            <p><strong>Helpline:</strong> 1195</p>
                            <p><strong>Crisis Text:</strong> 85258</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
