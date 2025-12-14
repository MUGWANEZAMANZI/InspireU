<div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6">
            <a href="{{ route('teacher.courses') }}" class="text-blue-600 hover:text-blue-800 flex items-center gap-2 mb-4">
                ← Back to My Courses
            </a>
            <h1 class="text-3xl font-bold text-gray-800">{{ $course->title }}</h1>
            <p class="text-gray-600 mt-2">Manage course content, modules, and lessons</p>
        </div>

        @if(session()->has('message'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('message') }}
            </div>
        @endif

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Modules & Lessons</h2>
            <button wire:click="openModuleModal" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                + Add Module
            </button>
        </div>

        <!-- Modules List -->
        @forelse($course->modules as $module)
            <div class="bg-white rounded-xl shadow-lg mb-6">
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white p-6 flex justify-between items-center">
                    <div>
                        <h3 class="text-xl font-bold">{{ $module->title }}</h3>
                        <p class="text-blue-100 mt-1">{{ $module->description }}</p>
                    </div>
                    <div class="flex gap-2">
                        <button wire:click="openModuleModal({{ $module->id }})" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg transition">
                            Edit
                        </button>
                        <button wire:click="deleteModule({{ $module->id }})" onclick="return confirm('Delete this module?')" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg transition">
                            Delete
                        </button>
                    </div>
                </div>

                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="font-semibold text-gray-800">Lessons ({{ $module->lessons->count() }})</h4>
                        <button wire:click="openLessonModal({{ $module->id }})" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                            + Add Lesson
                        </button>
                    </div>

                    @forelse($module->lessons as $lesson)
                        <div class="border border-gray-200 rounded-lg p-4 mb-3 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                @if($lesson->content_type === 'video')
                                    <span class="text-2xl">🎥</span>
                                @elseif($lesson->content_type === 'document')
                                    <span class="text-2xl">📄</span>
                                @else
                                    <span class="text-2xl">🔗</span>
                                @endif
                                
                                <div>
                                    <h5 class="font-semibold text-gray-800">{{ $lesson->title }}</h5>
                                    <p class="text-sm text-gray-600">{{ $lesson->description }}</p>
                                    @if($lesson->duration_minutes)
                                        <span class="text-xs text-gray-500">⏱ {{ $lesson->duration_minutes }} minutes</span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="flex gap-2">
                                @if($lesson->is_free_preview)
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs">Free Preview</span>
                                @endif
                                <button wire:click="deleteLesson({{ $lesson->id }})" onclick="return confirm('Delete this lesson?')" class="text-red-600 hover:text-red-800">
                                    Delete
                                </button>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4">No lessons yet. Add your first lesson!</p>
                    @endforelse
                </div>
            </div>
        @empty
            <div class="text-center py-20">
                <div class="text-6xl mb-4">📖</div>
                <p class="text-xl text-gray-600 mb-2">No modules yet</p>
                <p class="text-gray-500 mb-6">Create your first module to start adding content</p>
                <button wire:click="openModuleModal" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                    + Create Module
                </button>
            </div>
        @endforelse
    </div>

    <!-- Module Modal -->
    @if($showModuleModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl m-4">
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-4 flex justify-between items-center rounded-t-xl">
                    <h2 class="text-2xl font-bold">{{ $moduleId ? 'Edit Module' : 'Add Module' }}</h2>
                    <button wire:click="$set('showModuleModal', false)" class="text-white hover:text-gray-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit="saveModule" class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Module Title *</label>
                        <input wire:model="module_title" type="text" class="w-full border border-gray-300 rounded-lg px-4 py-2" required>
                        @error('module_title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea wire:model="module_description" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Order</label>
                        <input wire:model="module_order" type="number" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                    </div>

                    <label class="flex items-center">
                        <input wire:model="is_module_published" type="checkbox" class="rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Publish Module</span>
                    </label>

                    <div class="flex gap-4 pt-4">
                        <button type="button" wire:click="$set('showModuleModal', false)" class="flex-1 bg-gray-200 text-gray-700 py-3 rounded-lg hover:bg-gray-300 transition">
                            Cancel
                        </button>
                        <button type="submit" class="flex-1 bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition">
                            Save Module
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Lesson Modal -->
    @if($showLessonModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 overflow-y-auto">
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl m-4">
                <div class="bg-gradient-to-r from-green-600 to-blue-600 text-white px-6 py-4 flex justify-between items-center rounded-t-xl">
                    <h2 class="text-2xl font-bold">Add Lesson</h2>
                    <button wire:click="$set('showLessonModal', false)" class="text-white hover:text-gray-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit="saveLesson" class="p-6 space-y-4 max-h-[80vh] overflow-y-auto">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Lesson Title *</label>
                        <input wire:model="lesson_title" type="text" class="w-full border border-gray-300 rounded-lg px-4 py-2" required>
                        @error('lesson_title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea wire:model="lesson_description" rows="2" class="w-full border border-gray-300 rounded-lg px-4 py-2"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Content Type *</label>
                        <select wire:model.live="content_type" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                            <option value="video">Video (YouTube)</option>
                            <option value="document">Document (Google Drive, PDF)</option>
                            <option value="external">External Link</option>
                        </select>
                    </div>

                    @if($content_type === 'video')
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">YouTube Video URL *</label>
                            <input wire:model="video_url" type="url" class="w-full border border-gray-300 rounded-lg px-4 py-2" placeholder="https://www.youtube.com/watch?v=...">
                            <p class="text-xs text-gray-500 mt-1">Paste the full YouTube video URL</p>
                            @error('video_url') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    @endif

                    @if($content_type === 'document')
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Document URL *</label>
                            <input wire:model="document_url" type="url" class="w-full border border-gray-300 rounded-lg px-4 py-2" placeholder="https://drive.google.com/...">
                            <p class="text-xs text-gray-500 mt-1">Google Drive link, PDF URL, etc.</p>
                        </div>

                        <label class="flex items-center">
                            <input wire:model="is_downloadable" type="checkbox" class="rounded border-gray-300">
                            <span class="ml-2 text-sm text-gray-700">Allow Download</span>
                        </label>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Text Content (Optional)</label>
                        <textarea wire:model="lesson_content" rows="4" class="w-full border border-gray-300 rounded-lg px-4 py-2" placeholder="Additional text content, instructions, etc."></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Duration (minutes)</label>
                            <input wire:model="duration_minutes" type="number" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Order</label>
                            <input wire:model="lesson_order" type="number" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input wire:model="is_free_preview" type="checkbox" class="rounded border-gray-300">
                            <span class="ml-2 text-sm text-gray-700">Free Preview (Accessible without enrollment)</span>
                        </label>

                        <label class="flex items-center">
                            <input wire:model="is_lesson_published" type="checkbox" class="rounded border-gray-300">
                            <span class="ml-2 text-sm text-gray-700">Publish Lesson</span>
                        </label>
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button type="button" wire:click="$set('showLessonModal', false)" class="flex-1 bg-gray-200 text-gray-700 py-3 rounded-lg hover:bg-gray-300 transition">
                            Cancel
                        </button>
                        <button type="submit" class="flex-1 bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 transition">
                            Save Lesson
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
