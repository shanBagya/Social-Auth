<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Google Tasks - {{ $user['name'] }}</title>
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
        .task-row {
            transition: all 0.2s ease;
        }
        .task-row:hover {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            transform: scale(1.01);
        }
        .completed-task {
            opacity: 0.7;
        }
        .completed-task .task-title {
            text-decoration: line-through;
            color: #9ca3af;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50 min-h-screen">
    <!-- Navigation Header -->
    <nav class="gradient-bg text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <div class="h-10 w-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                        <i class="fas fa-tasks text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold">Google Tasks</h1>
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
        <!-- Header Section -->
        <div class="text-center mb-12 animate-fade-in">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Your Task Management</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Stay organized and productive with your Google Tasks
            </p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-2xl shadow-xl p-6 animate-fade-in" style="animation-delay: 0.1s;">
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
            
            <div class="bg-white rounded-2xl shadow-xl p-6 animate-fade-in" style="animation-delay: 0.2s;">
                <div class="flex items-center">
                    <div class="h-12 w-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-check-circle text-white"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Completed</p>
                        <p class="text-2xl font-bold text-gray-900">
                            {{ count(array_filter($tasks, function($task) { return $task->getStatus() === 'completed'; })) }}
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-xl p-6 animate-fade-in" style="animation-delay: 0.3s;">
                <div class="flex items-center">
                    <div class="h-12 w-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-folder text-white"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Task Lists</p>
                        <p class="text-2xl font-bold text-gray-900">{{ count($tasklists) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enhanced Tasks Section -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden animate-fade-in" style="animation-delay: 0.4s;">
            <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4">
                <div class="flex items-center">
                    <i class="fas fa-list-check text-white text-xl mr-3"></i>
                    <h2 class="text-xl font-semibold text-white">Your Tasks</h2>
                </div>
                <p class="text-green-100 text-sm mt-1">Tasks from your primary task list</p>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <i class="fas fa-tasks mr-2"></i>Task
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <i class="fas fa-check-circle mr-2"></i>Status
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <i class="fas fa-calendar mr-2"></i>Due Date
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <i class="fas fa-sticky-note mr-2"></i>Notes
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($tasks as $task)
                        <tr class="task-row {{ $task->getStatus() === 'completed' ? 'completed-task' : '' }}">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-12 w-12">
                                        <div class="h-12 w-12 rounded-full bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center shadow-lg">
                                            <i class="fas fa-check-square text-white"></i>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900 task-title">
                                            {{ $task->getTitle() }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $task->getStatus() === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    <i class="fas {{ $task->getStatus() === 'completed' ? 'fa-check-circle' : 'fa-clock' }} mr-1"></i>
                                    {{ ucfirst($task->getStatus()) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                @if($task->getDue())
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-calendar-alt text-green-500"></i>
                                        <span>{{ \Carbon\Carbon::parse($task->getDue())->format('M j, Y') }}</span>
                                    </div>
                                @else
                                    <span class="text-gray-400 flex items-center">
                                        <i class="fas fa-minus mr-1"></i>
                                        No due date
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                @if($task->getNotes())
                                    <div class="flex items-start space-x-2">
                                        <i class="fas fa-sticky-note text-blue-500 mt-1"></i>
                                        <span class="line-clamp-2">{{ Str::limit($task->getNotes(), 100) }}</span>
                                    </div>
                                @else
                                    <span class="text-gray-400 flex items-center">
                                        <i class="fas fa-minus mr-1"></i>
                                        No notes
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <div class="h-16 w-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                        <i class="fas fa-clipboard-list text-gray-400 text-2xl"></i>
                                    </div>
                                    <p class="text-lg font-medium text-gray-900 mb-2">No tasks found</p>
                                    <p class="text-sm text-gray-600">You don't have any tasks in your primary task list.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if(count($tasklists) > 0)
        <!-- Enhanced Task Lists Section -->
        <div class="mt-8 bg-white rounded-2xl shadow-xl overflow-hidden animate-fade-in" style="animation-delay: 0.5s;">
            <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-4">
                <div class="flex items-center">
                    <i class="fas fa-folder text-white text-xl mr-3"></i>
                    <h2 class="text-xl font-semibold text-white">Your Task Lists</h2>
                </div>
                <p class="text-purple-100 text-sm mt-1">Available task lists in your account</p>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($tasklists as $tasklist)
                    <div class="card-hover border border-gray-200 rounded-xl p-4 bg-gradient-to-br from-purple-50 to-purple-100">
                        <div class="flex items-center space-x-3">
                            <div class="h-10 w-10 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-folder text-white"></i>
                            </div>
                            <div>
                                <h3 class="font-medium text-gray-900">{{ $tasklist->getTitle() }}</h3>
                                <p class="text-sm text-gray-500">ID: {{ Str::limit($tasklist->getId(), 20) }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</body>
</html> 