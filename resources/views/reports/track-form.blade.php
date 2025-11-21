
<!-- ============================================ -->
<!-- VIEW 4: TRACK REPORT FORM -->
<!-- File: resources/views/reports/track-form.blade.php -->
<!-- ============================================ -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Report - Survivor Support</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen py-12">
        <div class="max-w-md mx-auto px-6">
            <a href="{{ route('home') }}" class="text-indigo-600 hover:underline mb-4 inline-block">&larr; Back to Home</a>

            <div class="bg-white rounded-lg shadow-lg p-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-4">Track Your Report</h1>
                <p class="text-gray-600 mb-8">Enter your reference number to check your report status.</p>

                @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg p-4 mb-6">
                    {{ session('error') }}
                </div>
                @endif

                <form action="{{ route('reports.track') }}" method="POST">
                    @csrf
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Reference Number</label>
                        <input
                            type="text"
                            name="reference_number"
                            placeholder="SR-XXXXXXXX"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 text-lg font-mono"
                        >
                        <p class="text-sm text-gray-500 mt-2">Example: SR-ABC12345</p>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700">
                        Track Report
                    </button>
                </form>

                <div class="mt-8 pt-6 border-t border-gray-200">
                    <p class="text-sm text-gray-600 text-center">
                        Don't have your reference number?
                        <a href="{{ route('reports.create') }}" class="text-indigo-600 hover:underline">Submit a new report</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
