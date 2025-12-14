<div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">My Courses</h1>
            
            <button wire:click="openModal" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                + Create New Course
            </button>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <div class="flex flex-wrap gap-4">
                <input
                    wire:model.live.debounce.300ms="search"
                    type="text"
                    placeholder="Search courses..."
                    class="flex-1 border border-gray-300 rounded-lg px-4 py-2"
                >
                
                <select wire:model.live="statusFilter" class="border border-gray-300 rounded-lg px-4 py-2">
                    <option value="">All Status</option>
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                    <option value="archived">Archived</option>
                </select>
            </div>
        </div>

        @if(session()->has('message'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('message') }}
            </div>
        @endif

        <!-- Courses List -->
        @if($courses->count())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($courses as $course)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="h-48 bg-gradient-to-br from-blue-400 to-purple-500 relative">
                            <div class="absolute top-4 right-4">
                                @if($course->status === 'published')
                                    <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">Published</span>
                                @elseif($course->status === 'draft')
                                    <span class="bg-yellow-500 text-white px-3 py-1 rounded-full text-sm font-semibold">Draft</span>
                                @else
                                    <span class="bg-gray-500 text-white px-3 py-1 rounded-full text-sm font-semibold">Archived</span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="p-6">
                            <span class="text-sm text-blue-600 font-semibold">{{ $course->category->name }}</span>
                            <h3 class="font-bold text-xl text-gray-800 mt-1 mb-2">{{ $course->title }}</h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $course->description }}</p>
                            
                            <div class="flex items-center justify-between text-sm text-gray-600 mb-4">
                                <span>👥 {{ $course->enrollments->count() }} students</span>
                                <span>
                                    @if($course->is_free)
                                        <span class="text-green-600 font-semibold">FREE</span>
                                    @else
                                        <span class="text-blue-600 font-semibold">${{ number_format($course->price, 2) }}</span>
                                    @endif
                                </span>
                            </div>

                            <div class="space-y-2">
                                <a href="{{ route('teacher.course.content', $course->id) }}" class="block w-full bg-blue-600 text-white text-center py-2 rounded-lg hover:bg-blue-700 transition">
                                    Manage Content
                                </a>
                                
                                @if(Auth::id() === $course->teacher_id)
                                    <div class="flex gap-2">
                                        <button wire:click="edit({{ $course->id }})" class="flex-1 bg-gray-200 text-gray-700 py-2 rounded-lg hover:bg-gray-300 transition">
                                            Edit
                                        </button>
                                        
                                        @if($course->status === 'draft')
                                            <button wire:click="publish({{ $course->id }})" class="flex-1 bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition">
                                                Publish
                                            </button>
                                        @else
                                            <button wire:click="unpublish({{ $course->id }})" class="flex-1 bg-yellow-600 text-white py-2 rounded-lg hover:bg-yellow-700 transition">
                                                Unpublish
                                            </button>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $courses->links() }}
            </div>
        @else
            <div class="text-center py-20">
                <div class="text-6xl mb-4">📚</div>
                <p class="text-xl text-gray-600 mb-2">No courses yet</p>
                <p class="text-gray-500 mb-6">Create your first course to get started</p>
                <button wire:click="openModal" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                    + Create Course
                </button>
            </div>
        @endif
    </div>

    <!-- Create/Edit Course Modal -->
    @if($showModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto m-4">
                <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex justify-between items-center">
                    <h2 class="text-2xl font-bold text-gray-800">
                        {{ $courseId ? 'Edit Course' : 'Create New Course' }}
                    </h2>
                    <button wire:click="closeModal" class="text-gray-500 hover:text-gray-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="p-6 space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Course Title *</label>
                        <input wire:model="title" type="text" class="w-full border border-gray-300 rounded-lg px-4 py-2" required>
                        @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category *</label>
                        <select wire:model="category_id" class="w-full border border-gray-300 rounded-lg px-4 py-2" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description *</label>
                        <textarea wire:model="description" rows="4" class="w-full border border-gray-300 rounded-lg px-4 py-2" required></textarea>
                        @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Learning Objectives</label>
                        <textarea wire:model="objectives" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2" placeholder="What will students learn?"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Level *</label>
                            <select wire:model="level" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                                <option value="beginner">Beginner</option>
                                <option value="intermediate">Intermediate</option>
                                <option value="advanced">Advanced</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Duration (hours)</label>
                            <input wire:model="duration_hours" type="number" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <label class="flex items-center">
                            <input wire:model.live="is_free" type="checkbox" class="rounded border-gray-300">
                            <span class="ml-2 text-sm text-gray-700">Free Course</span>
                        </label>
                    </div>

                    @if(!$is_free)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Price ($) *</label>
                            <input wire:model="price" type="number" step="0.01" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                            @error('price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    @endif

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                            <input wire:model="start_date" type="date" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
                            <input wire:model="end_date" type="date" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Max Students</label>
                        <input wire:model="max_students" type="number" class="w-full border border-gray-300 rounded-lg px-4 py-2" placeholder="Leave empty for unlimited">
                    </div>

                    <div class="flex gap-4 pt-4 border-t border-gray-200">
                        <button type="button" wire:click="closeModal" class="flex-1 bg-gray-200 text-gray-700 py-3 rounded-lg hover:bg-gray-300 transition">
                            Cancel
                        </button>
                        <button type="submit" class="flex-1 bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition">
                            {{ $courseId ? 'Update Course' : 'Create Course' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
