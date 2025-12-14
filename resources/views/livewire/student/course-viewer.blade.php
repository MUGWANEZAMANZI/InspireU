<div class="min-h-screen bg-gray-100">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar - Course Content -->
        <div class="w-80 bg-white border-r border-gray-200 overflow-y-auto">
            <div class="p-4 border-b border-gray-200 bg-gradient-to-r from-blue-600 to-purple-600 text-white">
                <a href="{{ route('student.courses') }}" class="text-white hover:text-blue-100 mb-2 inline-block">
                    ← Back to My Courses
                </a>
                <h2 class="text-lg font-bold">{{ $course->title }}</h2>
                <div class="mt-2 bg-white/20 rounded-full h-2">
                    <div class="bg-white h-2 rounded-full transition-all duration-300" style="width: {{ $enrollment->progress_percentage }}%"></div>
                </div>
                <p class="text-sm mt-1">{{ $enrollment->progress_percentage }}% Complete</p>
                
                @if($enrollment->status === 'completed')
                    <a href="{{ route('student.certificate', $course->id) }}" 
                       class="mt-3 block bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-2 px-4 rounded-lg text-center transition">
                        🏆 View Certificate
                    </a>
                @endif
            </div>

            <!-- Modules & Lessons List -->
            <div class="p-4">
                @foreach($course->modules as $module)
                    <div class="mb-4">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-semibold text-gray-800">{{ $module->title }}</h3>
                            <span class="text-xs text-gray-500">
                                {{ $module->lessons->where('is_completed', true)->count() }}/{{ $module->lessons->count() }}
                            </span>
                        </div>
                        
                        <div class="space-y-1">
                            @foreach($module->lessons as $lesson)
                                @php
                                    $isCompleted = $lesson->isCompletedBy(auth()->id());
                                    $isActive = $selectedLesson && $selectedLesson->id === $lesson->id;
                                @endphp
                                
                                <button 
                                    wire:click="selectLesson({{ $lesson->id }})"
                                    class="w-full text-left px-3 py-2 rounded-lg flex items-center gap-2 transition
                                        {{ $isActive ? 'bg-blue-100 border-l-4 border-blue-600' : 'hover:bg-gray-50' }}">
                                    
                                    <!-- Icon based on content type -->
                                    @if($lesson->content_type === 'video')
                                        <span class="text-lg">🎥</span>
                                    @elseif($lesson->content_type === 'document')
                                        <span class="text-lg">📄</span>
                                    @else
                                        <span class="text-lg">🔗</span>
                                    @endif
                                    
                                    <div class="flex-1">
                                        <p class="text-sm {{ $isActive ? 'font-semibold text-blue-700' : 'text-gray-700' }}">
                                            {{ $lesson->title }}
                                        </p>
                                        @if($lesson->duration_minutes)
                                            <p class="text-xs text-gray-500">{{ $lesson->duration_minutes }} min</p>
                                        @endif
                                    </div>
                                    
                                    @if($isCompleted)
                                        <span class="text-green-500">✓</span>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 overflow-y-auto">
            @if($selectedLesson)
                <div class="bg-white">
                    <!-- Lesson Header -->
                    <div class="border-b border-gray-200 p-6">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <span class="text-sm text-blue-600 font-semibold">{{ $currentModule->title }}</span>
                                <h1 class="text-3xl font-bold text-gray-900 mt-1">{{ $selectedLesson->title }}</h1>
                                @if($selectedLesson->description)
                                    <p class="text-gray-600 mt-2">{{ $selectedLesson->description }}</p>
                                @endif
                            </div>
                            
                            @if(!$selectedLesson->isCompletedBy(auth()->id()))
                                <button 
                                    wire:click="markAsComplete({{ $selectedLesson->id }})"
                                    class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition flex items-center gap-2">
                                    <span>✓</span> Mark as Complete
                                </button>
                            @else
                                <div class="bg-green-100 text-green-800 px-6 py-2 rounded-lg flex items-center gap-2">
                                    <span>✓</span> Completed
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Lesson Content -->
                    <div class="p-6">
                        @if($selectedLesson->content_type === 'video' && $selectedLesson->video_url)
                            <!-- YouTube Video Embed -->
                            <div class="aspect-video bg-black rounded-lg overflow-hidden mb-6">
                                @php
                                    // Extract YouTube video ID
                                    preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\?\/]+)/', $selectedLesson->video_url, $matches);
                                    $videoId = $matches[1] ?? null;
                                @endphp
                                
                                @if($videoId)
                                    <iframe 
                                        class="w-full h-full"
                                        src="https://www.youtube.com/embed/{{ $videoId }}?rel=0" 
                                        frameborder="0" 
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                        allowfullscreen>
                                    </iframe>
                                @else
                                    <div class="flex items-center justify-center h-full text-white">
                                        <p>Invalid video URL</p>
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if($selectedLesson->content_type === 'document' && $selectedLesson->document_url)
                            <!-- Document Viewer -->
                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 mb-6">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="font-semibold text-gray-800">📄 Course Material</h3>
                                    @if($selectedLesson->is_downloadable)
                                        <a href="{{ $selectedLesson->document_url }}" 
                                           target="_blank"
                                           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                                            Download
                                        </a>
                                    @endif
                                </div>
                                
                                @if(Str::contains($selectedLesson->document_url, 'drive.google.com'))
                                    <!-- Google Drive Embed -->
                                    <iframe 
                                        src="{{ $selectedLesson->document_url }}" 
                                        class="w-full h-[600px] rounded-lg"
                                        frameborder="0">
                                    </iframe>
                                @else
                                    <a href="{{ $selectedLesson->document_url }}" 
                                       target="_blank"
                                       class="text-blue-600 hover:underline">
                                        View Document
                                    </a>
                                @endif
                            </div>
                        @endif

                        @if($selectedLesson->content)
                            <!-- Text Content -->
                            <div class="prose max-w-none mb-6">
                                {!! nl2br(e($selectedLesson->content)) !!}
                            </div>
                        @endif

                        <!-- Navigation Buttons -->
                        <div class="flex items-center justify-between mt-8 pt-6 border-t border-gray-200">
                            @php
                                $allLessons = $course->modules->flatMap->lessons;
                                $currentIndex = $allLessons->search(fn($l) => $l->id === $selectedLesson->id);
                                $previousLesson = $currentIndex > 0 ? $allLessons[$currentIndex - 1] : null;
                                $nextLesson = $currentIndex < $allLessons->count() - 1 ? $allLessons[$currentIndex + 1] : null;
                            @endphp

                            @if($previousLesson)
                                <button 
                                    wire:click="selectLesson({{ $previousLesson->id }})"
                                    class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-300 transition">
                                    ← Previous Lesson
                                </button>
                            @else
                                <div></div>
                            @endif

                            @if($nextLesson)
                                <button 
                                    wire:click="selectLesson({{ $nextLesson->id }})"
                                    class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                                    Next Lesson →
                                </button>
                            @else
                                <div class="bg-green-600 text-white px-6 py-3 rounded-lg">
                                    🎉 Course Complete!
                                </div>
                            @endif
                        </div>

                        <!-- Quiz Section (if applicable) -->
                        @if($currentModule->quizzes->count() > 0)
                            <div class="mt-8 p-6 bg-purple-50 border border-purple-200 rounded-lg">
                                <h3 class="text-xl font-bold text-gray-800 mb-4">📝 Module Quiz</h3>
                                <p class="text-gray-600 mb-4">Test your knowledge on this module</p>
                                @foreach($currentModule->quizzes as $quiz)
                                    <a href="{{ route('student.quiz', $quiz->id) }}" 
                                       class="inline-block bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition">
                                        Take Quiz: {{ $quiz->title }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                @if(session()->has('message'))
                    <div class="fixed bottom-4 right-4 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg">
                        {{ session('message') }}
                    </div>
                @endif
            @else
                <div class="flex items-center justify-center h-full">
                    <div class="text-center">
                        <div class="text-6xl mb-4">📚</div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Select a lesson to begin</h3>
                        <p class="text-gray-600">Choose a lesson from the sidebar to start learning</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
