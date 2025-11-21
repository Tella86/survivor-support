
<!-- ============================================ -->
<!-- VIEW 2: REPORT CREATION FORM -->
<!-- File: resources/views/reports/create.blade.php -->
<!-- ============================================ -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Report - Survivor Support</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen py-12">
        <div class="container mx-auto px-6">
            <!-- Header -->
            <div class="max-w-4xl mx-auto mb-8">
                <a href="{{ route('home') }}" class="text-indigo-600 hover:underline mb-4 inline-block">&larr; Back to Home</a>
                <h1 class="text-4xl font-bold text-gray-900 mb-4">Submit a Report</h1>
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
                    <p class="text-sm text-blue-700">
                        <strong>Your safety is our priority.</strong> All information is confidential.
                        You can report anonymously, and only authorized staff will have access to your report.
                    </p>
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data" class="max-w-4xl mx-auto bg-white rounded-lg shadow-lg p-8">
                @csrf

                <!-- Organization Selection -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Select Support Organization <span class="text-red-600">*</span>
                    </label>
                    <select name="organization_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        <option value="">-- Select Organization --</option>
                        @foreach($organizations as $org)
                            <option value="{{ $org->id }}">{{ $org->name }}</option>
                        @endforeach
                    </select>
                    @error('organization_id')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Incident Details -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Incident Details</h2>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Type of Abuse <span class="text-red-600">*</span>
                        </label>
                        <select name="abuse_type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            <option value="">-- Select Type --</option>
                            <option value="physical">Physical Abuse</option>
                            <option value="sexual">Sexual Abuse</option>
                            <option value="emotional">Emotional/Psychological Abuse</option>
                            <option value="financial">Financial Abuse</option>
                            <option value="digital">Digital/Online Harassment</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Describe What Happened <span class="text-red-600">*</span>
                        </label>
                        <textarea name="incident_description" rows="6" required placeholder="Please provide as much detail as you feel comfortable sharing..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"></textarea>
                        <p class="text-sm text-gray-500 mt-1">Minimum 20 characters</p>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Incident Date</label>
                            <input type="date" name="incident_date" max="{{ date('Y-m-d') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Location (Optional)</label>
                            <input type="text" name="incident_location" placeholder="City or area" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="ongoing" value="1" class="mr-2">
                            <span class="text-sm text-gray-700">This is an ongoing situation</span>
                        </label>
                    </div>

                    <div class="mb-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="immediate_danger" value="1" class="mr-2">
                            <span class="text-sm font-medium text-red-600">I am in immediate danger</span>
                        </label>
                    </div>
                </div>

                <!-- Perpetrator Information (Optional) -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Perpetrator Information (Optional)</h2>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Relationship to You</label>
                        <select name="relationship_to_survivor" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            <option value="">-- Select --</option>
                            <option value="intimate_partner">Current Intimate Partner</option>
                            <option value="ex_partner">Ex-Partner</option>
                            <option value="family_member">Family Member</option>
                            <option value="friend">Friend</option>
                            <option value="acquaintance">Acquaintance</option>
                            <option value="stranger">Stranger</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Additional Details (Optional)</label>
                        <textarea name="perpetrator_details" rows="3" placeholder="Any details you feel comfortable sharing..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"></textarea>
                    </div>
                </div>

                <!-- Support Needed -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Support Needed</h2>
                    <p class="text-sm text-gray-600 mb-4">Select all that apply:</p>

                    <div class="grid md:grid-cols-2 gap-3">
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                            <input type="checkbox" name="support_needed[]" value="medical" class="mr-3">
                            <span>Medical Care</span>
                        </label>
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                            <input type="checkbox" name="support_needed[]" value="legal" class="mr-3">
                            <span>Legal Assistance</span>
                        </label>
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                            <input type="checkbox" name="support_needed[]" value="counseling" class="mr-3">
                            <span>Counseling/Therapy</span>
                        </label>
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                            <input type="checkbox" name="support_needed[]" value="shelter" class="mr-3">
                            <span>Safe Shelter</span>
                        </label>
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                            <input type="checkbox" name="support_needed[]" value="financial" class="mr-3">
                            <span>Financial Support</span>
                        </label>
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                            <input type="checkbox" name="support_needed[]" value="other" class="mr-3">
                            <span>Other</span>
                        </label>
                    </div>
                </div>

                <!-- Police Report -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Police Report</h2>

                    <div class="mb-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="police_report_filed" value="1" id="policeReportCheck" class="mr-2">
                            <span class="text-sm text-gray-700">I have filed a police report</span>
                        </label>
                    </div>

                    <div id="policeReportNumber" style="display: none;">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Police Report Number</label>
                        <input type="text" name="police_report_number" placeholder="OB/123/2024" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>

                <!-- Your Information (Optional) -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Your Information (Optional)</h2>
                    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-4">
                        <p class="text-sm text-yellow-700">
                            Providing your contact information is optional but helps us provide better support.
                            You can remain anonymous if you prefer.
                        </p>
                    </div>

                    <div class="mb-4">
                        <label class="flex items-center mb-4">
                            <input type="checkbox" name="anonymous" value="1" id="anonymousCheck" class="mr-2">
                            <span class="text-sm font-medium text-gray-700">I want to remain anonymous</span>
                        </label>
                    </div>

                    <div id="contactInfo">
                        <div class="grid md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Your Name</label>
                                <input type="text" name="survivor_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                <input type="email" name="survivor_email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            </div>
                        </div>

                        <div class="grid md:grid-cols-3 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                                <input type="text" name="survivor_phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Age</label>
                                <input type="number" name="survivor_age" min="1" max="120" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Gender</label>
                                <select name="survivor_gender" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                    <option value="">-- Select --</option>
                                    <option value="female">Female</option>
                                    <option value="male">Male</option>
                                    <option value="non_binary">Non-binary</option>
                                    <option value="prefer_not_to_say">Prefer not to say</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Notes -->
                <div class="mb-8">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Additional Notes</label>
                    <textarea name="additional_notes" rows="4" placeholder="Any other information you'd like to share..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>

                <!-- Attachments -->
                <div class="mb-8">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Attachments (Optional)</label>
                    <input type="file" name="attachments[]" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    <p class="text-sm text-gray-500 mt-1">You can upload photos, documents, or evidence (max 10MB per file)</p>
                </div>

                <!-- Consent -->
                <div class="mb-8 bg-gray-50 p-6 rounded-lg">
                    <label class="flex items-start">
                        <input type="checkbox" name="consent_statement" value="1" required class="mt-1 mr-3">
                        <span class="text-sm text-gray-700">
                            I consent to sharing this information with authorized staff for the purpose of accessing support services.
                            I understand that my information will be kept confidential and used only to help me access the support I need.
                            <span class="text-red-600">*</span>
                        </span>
                    </label>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-between items-center">
                    <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900">Cancel</a>
                    <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-indigo-700">
                        Submit Report
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Toggle police report number field
        document.getElementById('policeReportCheck').addEventListener('change', function() {
            document.getElementById('policeReportNumber').style.display = this.checked ? 'block' : 'none';
        });

        // Toggle contact info based on anonymous checkbox
        document.getElementById('anonymousCheck').addEventListener('change', function() {
            const contactInfo = document.getElementById('contactInfo');
            if (this.checked) {
                contactInfo.style.opacity = '0.5';
                contactInfo.querySelectorAll('input, select').forEach(el => el.disabled = true);
            } else {
                contactInfo.style.opacity = '1';
                contactInfo.querySelectorAll('input, select').forEach(el => el.disabled = false);
            }
        });
    </script>
</body>
</html>
