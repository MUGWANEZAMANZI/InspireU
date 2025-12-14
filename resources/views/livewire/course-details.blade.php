<div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('courses') }}" class="text-blue-600 hover:text-blue-800 flex items-center gap-2">
                ← Back to Courses
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Course Header -->
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl p-8 text-white">
                    <div class="mb-4">
                        <span class="bg-white/20 px-3 py-1 rounded-full text-sm">{{ $course->category->name }}</span>
                    </div>
                    <h1 class="text-4xl font-bold mb-4">{{ $course->title }}</h1>
                    <p class="text-blue-100 text-lg mb-6">{{ $course->description }}</p>
                    
                    <div class="flex items-center gap-6 text-sm">
                        <div class="flex items-center gap-2">
                            <span>⭐ {{ number_format($course->average_rating, 1) }}</span>
                            <span>({{ $course->reviews->count() }} reviews)</span>
                        </div>
                        <div>👥 {{ $course->total_students }} students</div>
                        <div>📚 {{ $course->total_lessons }} lessons</div>
                    </div>
                </div>

                <!-- Course Modules -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold mb-6">Course Content</h2>
                    
                    @foreach($course->modules as $module)
                        <div class="mb-4 border rounded-lg">
                            <div class="bg-gray-50 p-4 font-semibold flex justify-between items-center">
                                <span>📂 {{ $module->title }}</span>
                                <span class="text-sm text-gray-600">{{ $module->lessons->count() }} lessons</span>
                            </div>
                            <div class="p-4 space-y-2">
                                @foreach($module->lessons as $lesson)
                                    <div class="flex items-center justify-between py-2 border-b last:border-b-0">
                                        <div class="flex items-center gap-3">
                                            @if($lesson->content_type === 'video')
                                                <span>🎥</span>
                                            @elseif($lesson->content_type === 'document')
                                                <span>📄</span>
                                            @else
                                                <span>🔗</span>
                                            @endif
                                            <span>{{ $lesson->title }}</span>
                                            @if($lesson->is_free_preview)
                                                <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Preview</span>
                                            @endif
                                        </div>
                                        @if($lesson->duration_minutes)
                                            <span class="text-sm text-gray-600">{{ $lesson->duration_minutes }} min</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Reviews -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold mb-6">Student Reviews</h2>
                    
                    @forelse($course->reviews->take(5) as $review)
                        <div class="mb-4 pb-4 border-b last:border-b-0">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full flex items-center justify-center text-white font-bold">
                                    {{ substr($review->student->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-semibold">{{ $review->student->name }}</p>
                                    <div class="flex items-center gap-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $review->rating)
                                                <span class="text-yellow-400">⭐</span>
                                            @else
                                                <span class="text-gray-300">⭐</span>
                                            @endif
                                        @endfor
                                    </div>
                                </div>
                            </div>
                            <p class="text-gray-700">{{ $review->comment }}</p>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center">No reviews yet</p>
                    @endforelse
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg p-6 sticky top-8">
                    <div class="text-center mb-6">
                        @if($course->is_free)
                            <div class="text-3xl font-bold text-green-600 mb-2">FREE</div>
                        @else
                            <div class="text-3xl font-bold text-gray-800 mb-2">${{ number_format($course->price, 2) }}</div>
                        @endif
                    </div>

                    @if(Auth::check() && Auth::user()->role === 'student')
                        @if($isEnrolled)
                            <a href="{{ route('student.course.viewer', $course->id) }}" class="block w-full bg-green-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-green-700 transition mb-4">
                                Continue Learning →
                            </a>
                            <div class="bg-blue-50 p-4 rounded-lg text-center">
                                <p class="text-sm text-gray-700">Progress</p>
                                <div class="mt-2 bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $enrollment->progress_percentage }}%"></div>
                                </div>
                                <p class="text-sm text-gray-700 mt-1">{{ $enrollment->progress_percentage }}% Complete</p>
                            </div>
                        @else
                            <button wire:click="enroll" class="block w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white text-center py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition mb-4">
                                Enroll Now
                            </button>
                        @endif
                    @elseif(Auth::check() && Auth::user()->role === 'teacher')
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-center">
                            <p class="text-sm text-yellow-800">
                                Teachers cannot enroll in courses. You can create your own courses instead.
                            </p>
                            <a href="{{ route('teacher.courses') }}" class="block mt-3 text-blue-600 hover:text-blue-800 font-semibold">
                                Go to My Courses →
                            </a>
                        </div>
                    @endif

                    <div class="space-y-4 mt-6">
                        <div class="flex items-center gap-3">
                            <span class="text-2xl">👨‍🏫</span>
                            <div>
                                <p class="text-sm text-gray-600">Instructor</p>
                                <p class="font-semibold">{{ $course->teacher->name }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="text-2xl">📊</span>
                            <div>
                                <p class="text-sm text-gray-600">Level</p>
                                <p class="font-semibold">{{ ucfirst($course->level) }}</p>
                            </div>
                        </div>

                        @if($course->duration_hours)
                            <div class="flex items-center gap-3">
                                <span class="text-2xl">⏱️</span>
                                <div>
                                    <p class="text-sm text-gray-600">Duration</p>
                                    <p class="font-semibold">{{ $course->duration_hours }} hours</p>
                                </div>
                            </div>
                        @endif

                        @if($course->start_date)
                            <div class="flex items-center gap-3">
                                <span class="text-2xl">📅</span>
                                <div>
                                    <p class="text-sm text-gray-600">Start Date</p>
                                    <p class="font-semibold">{{ $course->start_date->format('M d, Y') }}</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    @if(session()->has('message'))
                        <div class="mt-4 bg-green-100 text-green-800 p-3 rounded-lg text-sm">
                            {{ session('message') }}
                        </div>
                    @endif

                    @if(session()->has('error'))
                        <div class="mt-4 bg-red-100 text-red-800 p-3 rounded-lg text-sm">
                            {{ session('error') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
