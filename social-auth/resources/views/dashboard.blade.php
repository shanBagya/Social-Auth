<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Google Dashboard - {{ $user['name'] }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .animate-fade-in {
            animation: fadeIn 0.6s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 min-h-screen">
    <!-- Navigation Header -->
    <nav class="gradient-bg text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <div class="h-10 w-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                        <i class="fas fa-google text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold">Google Dashboard</h1>
                        <p class="text-sm text-white text-opacity-80">Welcome back, {{ $user['name'] }}</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('calendar') }}" class="glass-effect px-4 py-2 rounded-lg hover:bg-white hover:bg-opacity-20 transition-all duration-200">
                        <i class="fas fa-calendar mr-2"></i>Calendar
                    </a>
                    <a href="{{ route('tasks') }}" class="glass-effect px-4 py-2 rounded-lg hover:bg-white hover:bg-opacity-20 transition-all duration-200">
                        <i class="fas fa-tasks mr-2"></i>Tasks
                    </a>
                    <a href="{{ route('mail') }}" class="glass-effect px-4 py-2 rounded-lg hover:bg-white hover:bg-opacity-20 transition-all duration-200">
                        <i class="fas fa-envelope mr-2"></i>Mail
                    </a>
                    <a href="{{ route('google.login') }}" class="bg-red-500 hover:bg-red-600 px-6 py-2 rounded-lg transition-all duration-200 flex items-center space-x-2">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Switch Account</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Welcome Section -->
        <div class="text-center mb-12 animate-fade-in">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Your Digital Workspace</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Manage your Google services in one beautiful, unified interface
            </p>
        </div>

        <!-- Quick Navigation Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <a href="{{ route('calendar') }}" class="card-hover bg-white rounded-2xl shadow-xl p-8 border border-gray-100 animate-fade-in" style="animation-delay: 0.1s;">
                <div class="flex items-center mb-6">
                    <div class="h-16 w-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-calendar-alt text-white text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-xl font-bold text-gray-900">Calendar</h3>
                        <p class="text-gray-600">Manage your schedule</p>
                    </div>
                </div>
                <p class="text-gray-600 mb-4">View and organize your upcoming events, meetings, and important dates.</p>
                <div class="flex items-center text-blue-600 font-medium">
                    <span>View Calendar</span>
                    <i class="fas fa-arrow-right ml-2"></i>
                </div>
            </a>

            <a href="{{ route('tasks') }}" class="card-hover bg-white rounded-2xl shadow-xl p-8 border border-gray-100 animate-fade-in" style="animation-delay: 0.2s;">
                <div class="flex items-center mb-6">
                    <div class="h-16 w-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-tasks text-white text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-xl font-bold text-gray-900">Tasks</h3>
                        <p class="text-gray-600">Stay organized</p>
                    </div>
                </div>
                <p class="text-gray-600 mb-4">Create, manage, and track your to-do lists and project tasks.</p>
                <div class="flex items-center text-green-600 font-medium">
                    <span>View Tasks</span>
                    <i class="fas fa-arrow-right ml-2"></i>
                </div>
            </a>

            <a href="{{ route('mail') }}" class="card-hover bg-white rounded-2xl shadow-xl p-8 border border-gray-100 animate-fade-in" style="animation-delay: 0.3s;">
                <div class="flex items-center mb-6">
                    <div class="h-16 w-16 bg-gradient-to-br from-red-500 to-red-600 rounded-2xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-envelope text-white text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-xl font-bold text-gray-900">Mail</h3>
                        <p class="text-gray-600">Check messages</p>
                    </div>
                </div>
                <p class="text-gray-600 mb-4">Access your Gmail inbox and manage your email communications.</p>
                <div class="flex items-center text-red-600 font-medium">
                    <span>View Mail</span>
                    <i class="fas fa-arrow-right ml-2"></i>
                </div>
            </a>
        </div>

        <!-- Summary Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Calendar Events Summary -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden animate-fade-in" style="animation-delay: 0.4s;">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                    <div class="flex items-center">
                        <i class="fas fa-calendar-check text-white text-xl mr-3"></i>
                        <h2 class="text-lg font-semibold text-white">Recent Events</h2>
                    </div>
                    <p class="text-blue-100 text-sm mt-1">Next 5 calendar events</p>
                </div>
                <div class="p-6">
                    @forelse($events as $event)
                    <div class="mb-4 last:mb-0">
                        <div class="flex items-start space-x-3">
                            <div class="h-2 w-2 bg-blue-500 rounded-full mt-2 flex-shrink-0"></div>
                            <div class="flex-1">
                                <div class="text-sm font-medium text-gray-900">{{ $event->getSummary() }}</div>
                                <div class="text-xs text-gray-500 mt-1">
                                    @if($event->start->dateTime)
                                        <i class="fas fa-clock mr-1"></i>
                                        {{ \Carbon\Carbon::parse($event->start->dateTime)->format('M j, g:i A') }}
                                    @else
                                        <i class="fas fa-calendar mr-1"></i>
                                        {{ \Carbon\Carbon::parse($event->start->date)->format('M j, Y') }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8">
                        <i class="fas fa-calendar-times text-gray-400 text-3xl mb-3"></i>
                        <p class="text-sm text-gray-500">No upcoming events</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Tasks Summary -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden animate-fade-in" style="animation-delay: 0.5s;">
                <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-white text-xl mr-3"></i>
                        <h2 class="text-lg font-semibold text-white">Recent Tasks</h2>
                    </div>
                    <p class="text-green-100 text-sm mt-1">Next 5 tasks</p>
                </div>
                <div class="p-6">
                    @forelse($tasks as $task)
                    <div class="mb-4 last:mb-0">
                        <div class="flex items-start space-x-3">
                            <div class="h-2 w-2 {{ $task->getStatus() === 'completed' ? 'bg-green-500' : 'bg-yellow-500' }} rounded-full mt-2 flex-shrink-0"></div>
                            <div class="flex-1">
                                <div class="text-sm font-medium text-gray-900 {{ $task->getStatus() === 'completed' ? 'line-through text-gray-500' : '' }}">
                                    {{ $task->getTitle() }}
                                </div>
                                <div class="text-xs text-gray-500 mt-1">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $task->getStatus() === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ ucfirst($task->getStatus()) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8">
                        <i class="fas fa-clipboard-list text-gray-400 text-3xl mb-3"></i>
                        <p class="text-sm text-gray-500">No tasks found</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Mail Summary -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden animate-fade-in" style="animation-delay: 0.6s;">
                <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4">
                    <div class="flex items-center">
                        <i class="fas fa-inbox text-white text-xl mr-3"></i>
                        <h2 class="text-lg font-semibold text-white">Recent Mail</h2>
                    </div>
                    <p class="text-red-100 text-sm mt-1">Latest 5 messages</p>
                </div>
                <div class="p-6">
                    @forelse($messages as $message)
                    <div class="mb-4 last:mb-0">
                        <div class="flex items-start space-x-3">
                            <div class="h-2 w-2 bg-red-500 rounded-full mt-2 flex-shrink-0"></div>
                            <div class="flex-1">
                                <div class="text-sm font-medium text-gray-900">{{ $message['subject'] }}</div>
                                <div class="text-xs text-gray-500 mt-1">
                                    <i class="fas fa-user mr-1"></i>
                                    {{ Str::limit($message['from'], 30) }}
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8">
                        <i class="fas fa-inbox text-gray-400 text-3xl mb-3"></i>
                        <p class="text-sm text-gray-500">No messages found</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="mt-12 grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-white rounded-2xl shadow-xl p-6 animate-fade-in" style="animation-delay: 0.7s;">
                <div class="flex items-center">
                    <div class="h-12 w-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-calendar-alt text-white"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Events</p>
                        <p class="text-2xl font-bold text-gray-900">{{ count($events) }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-xl p-6 animate-fade-in" style="animation-delay: 0.8s;">
                <div class="flex items-center">
                    <div class="h-12 w-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-tasks text-white"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Tasks</p>
                        <p class="text-2xl font-bold text-gray-900">{{ count($tasks) }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-xl p-6 animate-fade-in" style="animation-delay: 0.9s;">
                <div class="flex items-center">
                    <div class="h-12 w-12 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-envelope text-white"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Messages</p>
                        <p class="text-2xl font-bold text-gray-900">{{ count($messages) }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-xl p-6 animate-fade-in" style="animation-delay: 1s;">
                <div class="flex items-center">
                    <div class="h-12 w-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Account</p>
                        <p class="text-lg font-bold text-gray-900">{{ $user['name'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
