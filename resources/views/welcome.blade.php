<!-- ============================================ -->
<!-- VIEW 1: WELCOME PAGE -->
<!-- File: resources/views/welcome.blade.php -->
<!-- ============================================ -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survivor Support Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow">
            <nav class="container mx-auto px-6 py-4">
                <div class="flex justify-between items-center">
                    <div class="text-2xl font-bold text-indigo-600">Survivor Support</div>
                    <div class="space-x-4">
                        <a href="{{ route('reports.create') }}" class="text-gray-700 hover:text-indigo-600">Submit Report</a>
                        <a href="{{ route('reports.track.form') }}" class="text-gray-700 hover:text-indigo-600">Track Report</a>
                        @auth
                            <a href="{{ route('dashboard') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-700 hover:text-indigo-600">Staff Login</a>
                        @endauth
                    </div>
                </div>
            </nav>
        </header>

        <!-- Hero Section -->
        <section class="py-20 bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
            <div class="container mx-auto px-6 text-center">
                <h1 class="text-5xl font-bold mb-6">You Are Not Alone</h1>
                <p class="text-xl mb-8 max-w-2xl mx-auto">
                    A safe, confidential platform to report abuse and access support services.
                    Your voice matters, and we're here to help.
                </p>
                <div class="space-x-4">
                    <a href="{{ route('reports.create') }}" class="bg-white text-indigo-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 inline-block">
                        Submit a Report
                    </a>
                    <a href="{{ route('reports.track.form') }}" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-indigo-600 inline-block">
                        Track Your Report
                    </a>
                </div>
            </div>
        </section>

        <!-- Features -->
        <section class="py-20">
            <div class="container mx-auto px-6">
                <h2 class="text-3xl font-bold text-center mb-12">How We Support You</h2>
                <div class="grid md:grid-cols-3 gap-8">
                    <div class="bg-white p-8 rounded-lg shadow-lg text-center">
                        <div class="text-4xl mb-4">🔒</div>
                        <h3 class="text-xl font-bold mb-2">Confidential</h3>
                        <p class="text-gray-600">Your information is secure and private. Report anonymously if you prefer.</p>
                    </div>
                    <div class="bg-white p-8 rounded-lg shadow-lg text-center">
                        <div class="text-4xl mb-4">🤝</div>
                        <h3 class="text-xl font-bold mb-2">Professional Support</h3>
                        <p class="text-gray-600">Trained staff ready to help you access medical, legal, and counseling services.</p>
                    </div>
                    <div class="bg-white p-8 rounded-lg shadow-lg text-center">
                        <div class="text-4xl mb-4">⏰</div>
                        <h3 class="text-xl font-bold mb-2">24/7 Access</h3>
                        <p class="text-gray-600">Submit reports and track status anytime, from anywhere.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Emergency Contact -->
        <section class="py-16 bg-red-50">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-2xl font-bold text-red-600 mb-4">In Immediate Danger?</h2>
                <p class="text-lg mb-4">If you're in immediate danger, please call emergency services:</p>
                <div class="text-3xl font-bold text-red-600">999 or 112</div>
            </div>
        </section>
    </div>
</body>
</html>
