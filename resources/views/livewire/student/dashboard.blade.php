<div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Student Dashboard</h1>
            
            <a href="{{ route('student.become.teacher') }}" class="bg-gradient-to-r from-purple-600 to-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:from-purple-700 hover:to-blue-700 transition">
                🎓 Become a Teacher
            </a>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Enrolled Courses</p>
                        <p class="text-3xl font-bold text-blue-600">{{ $stats['enrolled_courses'] }}</p>
                    </div>
                    <div class="text-4xl">📚</div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">In Progress</p>
                        <p class="text-3xl font-bold text-yellow-600">{{ $stats['in_progress'] }}</p>
                    </div>
                    <div class="text-4xl">⏳</div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Completed</p>
                        <p class="text-3xl font-bold text-green-600">{{ $stats['completed_courses'] }}</p>
                    </div>
                    <div class="text-4xl">✅</div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Certificates</p>
                        <p class="text-3xl font-bold text-purple-600">{{ $stats['certificates'] }}</p>
                    </div>
                    <div class="text-4xl">🏆</div>
                </div>
            </div>
        </div>

        <!-- Continue Learning -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <h2 class="text-2xl font-bold mb-6">Continue Learning</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($continue_learning as $enrollment)
                    <div class="border rounded-lg overflow-hidden hover:shadow-lg transition">
                        <div class="h-32 bg-gradient-to-br from-blue-400 to-purple-500"></div>
                        <div class="p-4">
                            <h3 class="font-bold text-lg mb-2">{{ $enrollment->course->title }}</h3>
                            <p class="text-sm text-gray-600 mb-3">By {{ $enrollment->course->teacher->name }}</p>
                            
                            <div class="mb-3">
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="text-gray-600">Progress</span>
                                    <span class="font-semibold">{{ $enrollment->progress_percentage }}%</span>
                                </div>
                                <div class="bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $enrollment->progress_percentage }}%"></div>
                                </div>
                            </div>

                            <a href="{{ route('student.course.viewer', $enrollment->course_id) }}" class="block w-full bg-blue-600 text-white text-center py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                                Continue
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-10">
                        <p class="text-gray-500">You haven't enrolled in any courses yet.</p>
                        <a href="{{ route('courses') }}" class="text-blue-600 hover:text-blue-800 mt-2 inline-block">Browse Courses →</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
