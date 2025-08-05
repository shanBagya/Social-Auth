<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gmail - {{ $user['name'] }}</title>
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
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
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
        .message-row {
            transition: all 0.2s ease;
        }
        .message-row:hover {
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
            transform: scale(1.01);
        }
        .unread-message {
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
        }
        .unread-message .message-subject {
            font-weight: 600;
            color: #1f2937;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-red-50 via-pink-50 to-orange-50 min-h-screen">
    <!-- Navigation Header -->
    <nav class="gradient-bg text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <div class="h-10 w-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                        <i class="fas fa-envelope text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold">Gmail</h1>
                        <p class="text-sm text-white text-opacity-80">Welcome back, {{ $user['name'] }}</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('dashboard') }}" class="glass-effect px-4 py-2 rounded-lg hover:bg-white hover:bg-opacity-20 transition-all duration-200">
                        <i class="fas fa-home mr-2"></i>Dashboard
                    </a>
                    <a href="{{ route('calendar') }}" class="glass-effect px-4 py-2 rounded-lg hover:bg-white hover:bg-opacity-20 transition-all duration-200">
                        <i class="fas fa-calendar mr-2"></i>Calendar
                    </a>
                    <a href="{{ route('tasks') }}" class="glass-effect px-4 py-2 rounded-lg hover:bg-white hover:bg-opacity-20 transition-all duration-200">
                        <i class="fas fa-tasks mr-2"></i>Tasks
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
        <!-- Header Section -->
        <div class="text-center mb-12 animate-fade-in">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Your Email Inbox</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Manage your Gmail messages and stay connected
            </p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-2xl shadow-xl p-6 animate-fade-in" style="animation-delay: 0.1s;">
                <div class="flex items-center">
                    <div class="h-12 w-12 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-envelope-open text-white"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Messages</p>
                        <p class="text-2xl font-bold text-gray-900">{{ count($messages) }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-xl p-6 animate-fade-in" style="animation-delay: 0.2s;">
                <div class="flex items-center">
                    <div class="h-12 w-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-clock text-white"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Latest Message</p>
                        <p class="text-sm font-bold text-gray-900">
                            @if(count($messages) > 0 && $messages[0]['date'])
                                {{ $messages[0]['date']->diffForHumans() }}
                            @else
                                N/A
                            @endif
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-xl p-6 animate-fade-in" style="animation-delay: 0.3s;">
                <div class="flex items-center">
                    <div class="h-12 w-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-user-friends text-white"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Unique Senders</p>
                        <p class="text-2xl font-bold text-gray-900">
                            {{ count(array_unique(array_column($messages, 'from'))) }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enhanced Mail Messages Section -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden animate-fade-in" style="animation-delay: 0.4s;">
            <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4">
                <div class="flex items-center">
                    <i class="fas fa-inbox text-white text-xl mr-3"></i>
                    <h2 class="text-xl font-semibold text-white">Recent Messages</h2>
                </div>
                <p class="text-red-100 text-sm mt-1">Your latest 20 Gmail messages</p>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <i class="fas fa-envelope mr-2"></i>Message
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <i class="fas fa-user mr-2"></i>From
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <i class="fas fa-clock mr-2"></i>Date
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <i class="fas fa-align-left mr-2"></i>Preview
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($messages as $message)
                        <tr class="message-row">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-12 w-12">
                                        <div class="h-12 w-12 rounded-full bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center shadow-lg">
                                            <i class="fas fa-envelope text-white"></i>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900 message-subject truncate max-w-xs">
                                            {{ $message['subject'] }}
                                        </div>
                                        <div class="text-xs text-gray-500">ID: {{ Str::limit($message['id'], 20) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <div class="max-w-xs truncate" title="{{ $message['from'] }}">
                                    <i class="fas fa-user-circle mr-2 text-red-500"></i>
                                    {{ $message['from'] }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                @if($message['date'])
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-calendar-alt text-green-500"></i>
                                        <span>{{ $message['date']->format('M j, Y g:i A') }}</span>
                                    </div>
                                @else
                                    <span class="text-gray-400 flex items-center">
                                        <i class="fas fa-question-circle mr-1"></i>
                                        No date
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                <div class="max-w-md">
                                    @if($message['snippet'])
                                        <div class="flex items-start space-x-2">
                                            <i class="fas fa-align-left text-blue-500 mt-1"></i>
                                            <span class="line-clamp-2">{{ Str::limit($message['snippet'], 150) }}</span>
                                        </div>
                                    @else
                                        <span class="text-gray-400 flex items-center">
                                            <i class="fas fa-minus mr-1"></i>
                                            No preview available
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <div class="h-16 w-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                        <i class="fas fa-inbox text-gray-400 text-2xl"></i>
                                    </div>
                                    <p class="text-lg font-medium text-gray-900 mb-2">No messages found</p>
                                    <p class="text-sm text-gray-600">You don't have any recent messages in your Gmail inbox.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html> 