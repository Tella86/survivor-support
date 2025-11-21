<!-- ============================================ -->
<!-- VIEW 3: CONFIRMATION PAGE -->
<!-- File: resources/views/reports/confirmation.blade.php -->
<!-- ============================================ -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Submitted - Survivor Support</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen py-12">
        <div class="max-w-2xl mx-auto px-6">
            <div class="bg-white rounded-lg shadow-lg p-8 text-center">
                <!-- Success Icon -->
                <div class="mb-6">
                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto">
                        <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                </div>

                <h1 class="text-3xl font-bold text-gray-900 mb-4">Report Submitted Successfully</h1>
                <p class="text-lg text-gray-600 mb-8">Your report has been received and will be reviewed by our team.</p>

                <!-- Reference Number -->
                <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-6 mb-8">
                    <p class="text-sm text-gray-600 mb-2">Your Reference Number:</p>
                    <p class="text-3xl font-bold text-indigo-600">{{ $report->reference_number }}</p>
                    <p class="text-sm text-gray-600 mt-4">Please save this number to track your report status.</p>
                </div>

                <!-- What Happens Next -->
                <div class="text-left mb-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">What Happens Next?</h2>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <span class="text-indigo-600 font-bold mr-3">1.</span>
                            <span class="text-gray-700">Your report will be reviewed by trained staff within 24 hours</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-indigo-600 font-bold mr-3">2.</span>
                            <span class="text-gray-700">A case manager will be assigned to your report</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-indigo-600 font-bold mr-3">3.</span>
                            <span class="text-gray-700">We'll connect you with appropriate support services</span>
                        </li>
                        @if(!$report->anonymous && $report->survivor_email)
                        <li class="flex items-start">
                            <span class="text-indigo-600 font-bold mr-3">4.</span>
                            <span class="text-gray-700">You'll receive updates via email at {{ $report->survivor_email }}</span>
                        </li>
                        @endif
                    </ul>
                </div>

                @if($report->immediate_danger)
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-8">
                    <p class="text-sm text-red-800 font-semibold">
                        ⚠️ Your report has been marked as urgent. Our team will prioritize your case.
                    </p>
                </div>
                @endif

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('reports.track.form') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700">
                        Track Report Status
                    </a>
                    <a href="{{ route('home') }}" class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-semibold hover:bg-gray-300">
                        Return Home
                    </a>
                </div>

                <!-- Support Resources -->
                <div class="mt-12 pt-8 border-t border-gray-200 text-left">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Need Immediate Help?</h3>
                    <div class="space-y-2 text-sm text-gray-600">
                        <p><strong>Emergency Services:</strong> 999 or 112</p>
                        <p><strong>National Helpline:</strong> 1195 (Gender Violence Recovery Centre)</p>
                        <p><strong>Crisis Text Line:</strong> Text SHOUT to 85258</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
