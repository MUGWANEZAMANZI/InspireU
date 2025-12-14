<div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">My Courses</h1>
            
            <select wire:model.live="statusFilter" class="border border-gray-300 rounded-lg px-4 py-2">
                <option value="">All Courses</option>
                <option value="active">Active</option>
                <option value="completed">Completed</option>
                <option value="pending">Pending</option>
            </select>
        </div>

        @if($enrollments->count())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($enrollments as $enrollment)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                        <div class="h-48 bg-gradient-to-br from-blue-400 to-purple-500 relative">
                            <div class="absolute top-4 right-4">
                                @if($enrollment->status === 'completed')
                                    <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">✓ Completed</span>
                                @elseif($enrollment->status === 'active')
                                    <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-semibold">In Progress</span>
                                @else
                                    <span class="bg-yellow-500 text-white px-3 py-1 rounded-full text-sm font-semibold">Pending</span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="p-6">
                            <span class="text-sm text-blue-600 font-semibold">{{ $enrollment->course->category->name }}</span>
                            <h3 class="font-bold text-xl text-gray-800 mt-1 mb-2">{{ $enrollment->course->title }}</h3>
                            
                            <div class="flex items-center gap-2 mb-4">
                                <div class="w-8 h-8 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full flex items-center justify-center text-white font-bold">
                                    {{ substr($enrollment->course->teacher->name, 0, 1) }}
                                </div>
                                <span class="text-sm text-gray-600">{{ $enrollment->course->teacher->name }}</span>
                            </div>

                            <div class="mb-4">
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="text-gray-600">Progress</span>
                                    <span class="font-semibold">{{ $enrollment->progress_percentage }}%</span>
                                </div>
                                <div class="bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full transition-all" style="width: {{ $enrollment->progress_percentage }}%"></div>
                                </div>
                            </div>

                            @if($enrollment->status === 'active')
                                <a href="{{ route('student.course.view', $enrollment->course_id) }}" class="block w-full bg-blue-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                                    Continue Learning
                                </a>
                            @elseif($enrollment->status === 'completed')
                                <button class="block w-full bg-green-600 text-white text-center py-3 rounded-lg font-semibold">
                                    View Certificate
                                </button>
                            @else
                                <div class="text-center text-gray-600 py-3">
                                    Awaiting approval
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $enrollments->links() }}
            </div>
        @else
            <div class="text-center py-20">
                <div class="text-6xl mb-4">📚</div>
                <p class="text-xl text-gray-600 mb-2">No courses found</p>
                <p class="text-gray-500 mb-6">Start your learning journey today!</p>
                <a href="{{ route('courses') }}" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                    Browse Courses
                </a>
            </div>
        @endif
    </div>
</div>
