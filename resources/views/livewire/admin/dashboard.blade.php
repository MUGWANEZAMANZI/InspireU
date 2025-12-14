<div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Admin Dashboard</h1>
            
            <a href="{{ route('admin.teacher.requests') }}" class="bg-purple-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-purple-700 transition">
                📋 Teacher Requests
            </a>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Total Students</p>
                        <p class="text-3xl font-bold text-blue-600">{{ $stats['total_students'] }}</p>
                    </div>
                    <div class="text-4xl">👥</div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Total Teachers</p>
                        <p class="text-3xl font-bold text-green-600">{{ $stats['total_teachers'] }}</p>
                    </div>
                    <div class="text-4xl">👨‍🏫</div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Total Courses</p>
                        <p class="text-3xl font-bold text-purple-600">{{ $stats['total_courses'] }}</p>
                    </div>
                    <div class="text-4xl">📚</div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Total Revenue</p>
                        <p class="text-3xl font-bold text-yellow-600">${{ number_format($stats['total_revenue'], 2) }}</p>
                    </div>
                    <div class="text-4xl">💰</div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Enrollments -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold mb-4">Recent Enrollments</h2>
                <div class="space-y-3">
                    @foreach($recent_enrollments as $enrollment)
                        <div class="flex items-center justify-between py-3 border-b last:border-b-0">
                            <div>
                                <p class="font-semibold">{{ $enrollment->student->name }}</p>
                                <p class="text-sm text-gray-600">{{ $enrollment->course->title }}</p>
                            </div>
                            <span class="text-xs px-2 py-1 rounded-full
                                @if($enrollment->status === 'active') bg-green-100 text-green-800
                                @elseif($enrollment->status === 'pending') bg-yellow-100 text-yellow-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($enrollment->status) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Recent Courses -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold mb-4">Recent Courses</h2>
                <div class="space-y-3">
                    @foreach($recent_courses as $course)
                        <div class="flex items-center justify-between py-3 border-b last:border-b-0">
                            <div>
                                <p class="font-semibold">{{ $course->title }}</p>
                                <p class="text-sm text-gray-600">By {{ $course->teacher->name }}</p>
                            </div>
                            <span class="text-xs px-2 py-1 rounded-full
                                @if($course->status === 'published') bg-green-100 text-green-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($course->status) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
