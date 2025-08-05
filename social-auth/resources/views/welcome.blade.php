<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Google Integration - Laravel</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    </head>
    <body class="bg-gradient-to-br from-blue-50 via-white to-purple-50 min-h-screen">
        <div class="min-h-screen flex items-center justify-center p-4">
            <div class="max-w-4xl w-full">
                <!-- Header -->
                <div class="text-center mb-12">
                    <div class="flex justify-center mb-6">
                        <div class="h-20 w-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center shadow-lg">
                            <i class="fas fa-google text-white text-3xl"></i>
                        </div>
                    </div>
                    <h1 class="text-4xl md:text-6xl font-bold text-gray-900 mb-4">
                        Google Integration
                    </h1>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                        Connect your Google account to access Calendar, Gmail, and Tasks in one unified dashboard
                    </p>
                </div>

                <!-- Features Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                    <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                        <div class="h-12 w-12 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-calendar-alt text-blue-600 text-xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Calendar</h3>
                        <p class="text-gray-600">View and manage your Google Calendar events with ease</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                        <div class="h-12 w-12 bg-red-100 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-envelope text-red-600 text-xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Gmail</h3>
                        <p class="text-gray-600">Access your Gmail messages and manage your inbox</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                        <div class="h-12 w-12 bg-green-100 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-tasks text-green-600 text-xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Tasks</h3>
                        <p class="text-gray-600">Organize your Google Tasks and stay productive</p>
                    </div>
                </div>

                <!-- Google Sign-in Button -->
                <div class="text-center">
                    <div class="bg-white rounded-2xl shadow-xl p-8 max-w-md mx-auto">
                        <div class="mb-6">
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">Get Started</h2>
                            <p class="text-gray-600">Sign in with your Google account to continue</p>
                        </div>
                        
                        <a href="{{ route('google.login') }}" 
                           class="inline-flex items-center justify-center w-full px-6 py-4 bg-white border-2 border-gray-300 rounded-xl text-gray-700 font-medium hover:bg-gray-50 hover:border-gray-400 transition-all duration-200 shadow-lg hover:shadow-xl">
                            <svg class="w-6 h-6 mr-3" viewBox="0 0 24 24">
                                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                            </svg>
                            <span class="text-lg">Continue with Google</span>
                        </a>
                        
                        <div class="mt-6 text-sm text-gray-500">
                            <p>By continuing, you agree to our Terms of Service and Privacy Policy</p>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="text-center mt-12">
                    <p class="text-gray-500">
                        Built with <i class="fas fa-heart text-red-500"></i> using Laravel & Google APIs
                    </p>
                </div>
            </div>
        </div>
    </body>
</html>
